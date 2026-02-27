<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Pengunjung;
use App\Models\Kriteria;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Penilaian;
use App\Models\HasilTopsis;
use Illuminate\Support\Facades\DB;
use App\Models\TahunAjaran;
use App\Models\SiswaSemester;


class PerhitunganController extends Controller
{
    public function data_hitung(Request $request)
    {
        // =============================
        // PARAMETER
        // =============================
        $tingkat = $request->query('kelas', 'X');

        // =============================
        // AMBIL ID TINGKAT
        // =============================
        $tingkatData = DB::table('tingkat')
            ->where('nama_tingkat', $tingkat)
            ->first();

        $idTingkat = $tingkatData ? $tingkatData->id_tingkat : null;

        if (!$idTingkat) {
            abort(404, 'Tingkat tidak ditemukan');
        }


        if (!in_array($tingkat, ['X','XI','XII'])) {
            abort(404);
        }

        $listTahun = TahunAjaran::orderBy('tahun_ajaran','desc')->get();

        $tahun_ajaran = $request->query('tahun_ajaran');
        $semester = $request->query('semester');

        // =============================
        // DEFAULT DATA (ANTI ERROR)
        // =============================
        $selectedTahun = null;
        $matriksX = [];
        $matriksR = [];
        $matriksY = [];
        $idealPositif = [];
        $idealNegatif = [];
        $hasil = collect();
        $bobot = [];

        // =============================
        // CEK FILTER LENGKAP
        // =============================
        if ($tahun_ajaran && $semester) {

            $selectedTahun = TahunAjaran::where('tahun_ajaran', $tahun_ajaran)
                ->where('semester', $semester)
                ->first();

            if ($selectedTahun) {

                // =============================
                // AMBIL DATA PENILAIAN
                // =============================
                $siswaSemester = SiswaSemester::with([
                    'siswa',
                    'penilaian.kriteria'
                ])
                ->whereHas('tingkat', function ($q) use ($tingkat) {
                    $q->where('nama_tingkat', $tingkat);
                })
                ->whereHas('tahunAjaran', function ($q) use ($tahun_ajaran, $semester) {
                    $q->where('tahun_ajaran', $tahun_ajaran)
                    ->where('semester', $semester);
                })
                ->whereHas('penilaian') 
                ->get();


                if ($siswaSemester->isNotEmpty()) {

                    // =============================
                    // AMBIL BOBOT
                    // =============================
                    $bobot_db = Kriteria::pluck('bobot','nama_kriteria')->toArray();

                    $bobot = [
                        'c1' => $bobot_db['Nilai Akademik'] ?? 0,
                        'c2' => $bobot_db['Prestasi Akademik'] ?? 0,
                        'c3' => $bobot_db['Prestasi Non-Akademik'] ?? 0,
                        'c4' => $bobot_db['Ekstrakurikuler'] ?? 0,
                        'c5' => $bobot_db['Absensi'] ?? 0,
                        'c6' => $bobot_db['Organisasi'] ?? 0,
                    ];

                    // =============================
                    // MATRIKS X
                    // =============================
                    $matriksX = [];

                    foreach ($siswaSemester as $smt) {

                        $nilai = [];

                        foreach ($smt->penilaian as $p) {
                            $nilai[$p->kriteria->nama_kriteria] = $p->nilai;
                        }

                        $matriksX[] = [
                            'id_siswa_smt' => $smt->id_siswa_smt, 
                            'siswa' => $smt->siswa,
                            'c1' => $nilai['Nilai Akademik'] ?? 0,
                            'c2' => $nilai['Prestasi Akademik'] ?? 0,
                            'c3' => $nilai['Prestasi Non-Akademik'] ?? 0,
                            'c4' => $nilai['Ekstrakurikuler'] ?? 0,
                            'c5' => $nilai['Absensi'] ?? 0,
                            'c6' => $nilai['Organisasi'] ?? 0,
                        ];
                    }



                    // =============================
                    // NORMALISASI (R)
                    // =============================
                    $pembagi = [];
                    foreach (['c1','c2','c3','c4','c5','c6'] as $c) {
                        $pembagi[$c] = sqrt(array_sum(array_map(fn($row)=>pow($row[$c],2),$matriksX)));
                    }

                    foreach ($matriksX as $row) {
                        $matriksR[] = [
                            'id_siswa_smt' => $row['id_siswa_smt'],
                            'siswa' => $row['siswa'],
                            'c1' => $pembagi['c1'] ? $row['c1']/$pembagi['c1'] : 0,
                            'c2' => $pembagi['c2'] ? $row['c2']/$pembagi['c2'] : 0,
                            'c3' => $pembagi['c3'] ? $row['c3']/$pembagi['c3'] : 0,
                            'c4' => $pembagi['c4'] ? $row['c4']/$pembagi['c4'] : 0,
                            'c5' => $pembagi['c5'] ? $row['c5']/$pembagi['c5'] : 0,
                            'c6' => $pembagi['c6'] ? $row['c6']/$pembagi['c6'] : 0,
                        ];
                    }


                    // =============================
                    // MATRIKS Y (TERBOBOT)
                    // =============================
                    foreach ($matriksR as $row) {
                        $matriksY[] = [
                            'id_siswa_smt' => $row['id_siswa_smt'],
                            'siswa' => $row['siswa'],
                            'c1' => $row['c1'] * $bobot['c1'],
                            'c2' => $row['c2'] * $bobot['c2'],
                            'c3' => $row['c3'] * $bobot['c3'],
                            'c4' => $row['c4'] * $bobot['c4'],
                            'c5' => $row['c5'] * $bobot['c5'],
                            'c6' => $row['c6'] * $bobot['c6'],
                        ];
                    }

                    // =============================
                    // IDEAL POSITIF & NEGATIF
                    // =============================
                    foreach (['c1','c2','c3','c4','c5','c6'] as $c) {
                        $col = array_column($matriksY,$c);
                        $idealPositif[$c] = max($col);
                        $idealNegatif[$c] = min($col);
                    }

                    // =============================
                    // HITUNG D+ D- & NILAI V
                    // =============================
                    foreach ($matriksY as $row) {

                        $dPlus = 0;
                        $dMinus = 0;

                        foreach (['c1','c2','c3','c4','c5','c6'] as $c) {
                            $dPlus += pow($row[$c]-$idealPositif[$c],2);
                            $dMinus += pow($row[$c]-$idealNegatif[$c],2);
                        }

                        $dPlus = sqrt($dPlus);
                        $dMinus = sqrt($dMinus);

                        $nilai_preferensi = ($dPlus+$dMinus)==0 ? 0 :
                            round($dMinus/($dPlus+$dMinus),5);

                        $hasil->push([
                            'id_siswa_smt' => $row['id_siswa_smt'],
                            'siswa' => $row['siswa'],
                            'd_plus' => $dPlus,
                            'd_minus' => $dMinus,
                            'nilai_preferensi' => $nilai_preferensi,
                        ]);
                    }

                    // =============================
                    // SORT & SIMPAN KE DATABASE
                    // =============================
                    $ranking = $hasil->sortByDesc('nilai_preferensi')->values();

                    if ($siswaSemester->isNotEmpty()) {

                        $ids = $siswaSemester->pluck('id_siswa_smt');

                        HasilTopsis::whereIn('id_siswa_smt', $ids)->delete();

                    }



                   foreach ($ranking as $index => $row) {

                    HasilTopsis::create([
                        'id_siswa_smt' => $row['id_siswa_smt'],
                        'd_plus' => $row['d_plus'],
                        'd_minus' => $row['d_minus'],
                        'nilai_preferensi' => $row['nilai_preferensi'],
                        'peringkat' => $index + 1,
                        // ← pakai yang dari atas saja
                    ]);
                }
                    $hasil = $ranking;
                }
            }
        }

        return view('data_hitung', compact(
            'tingkat',
            'listTahun',
            'selectedTahun',
            'matriksX',
            'matriksR',
            'matriksY',
            'idealPositif',
            'idealNegatif',
            'hasil',
            'bobot'
        ));
    }

    // =============================
    // FILTER PER TINGKAT
    // =============================
    public function X()
    {
        $data = SiswaSemester::with('siswa')
            ->whereHas('tingkat', function ($q) {
                $q->where('nama_tingkat', 'X');
            })
            ->get();

        return view('hitung.X', compact('data'));
    }

    public function XI()
    {
        $data = SiswaSemester::with('siswa')
            ->whereHas('tingkat', function ($q) {
                $q->where('nama_tingkat', 'XI');
            })
            ->get();

        return view('hitung.XI', compact('data'));
    }

    public function XII()
    {
        $data = SiswaSemester::with('siswa')
            ->whereHas('tingkat', function ($q) {
                $q->where('nama_tingkat', 'XII');
            })
            ->get();

        return view('hitung.XII', compact('data'));
    }
}
