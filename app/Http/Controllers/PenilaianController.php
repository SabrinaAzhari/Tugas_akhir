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
use Illuminate\Support\Facades\DB;
use App\Models\TahunAjaran;
use App\Models\SiswaSemester;


class PenilaianController extends Controller
{
    // Penilaian kelas X
    public function penilaian_siswaX(Request $request)
    {
    $tahun = $request->tahun_ajaran;
    $semester = $request->semester;

    $query = Siswa::with([
        'siswaSemester.kelasRelasi',
        'siswaSemester.penilaian'
    ])
    ->whereHas('siswaSemester.kelasRelasi', function ($q) {
        $q->where('nama_kelas', 'LIKE', 'X.%');
    });

    // FILTER HANYA JIKA KEDUANYA ADA
    if (!empty($tahun) && !empty($semester)) {

        $query->whereHas('siswaSemester', function ($q) use ($tahun, $semester) {
            $q->whereHas('tahunAjaran', function ($t) use ($tahun, $semester) {
                $t->where('tahun_ajaran', $tahun)
                  ->where('semester', $semester);
            });
        });

    }

    $siswa = $query->paginate(10)->withQueryString();

    $siswa->getCollection()->transform(function ($item) use ($tahun, $semester) {

    // Kalau tahun & semester dipilih → cek sesuai filter
    if (!empty($tahun) && !empty($semester)) {

        $item->sudah_dinilai = $item->siswaSemester()
            ->whereHas('tahunAjaran', function ($q) use ($tahun, $semester) {
                $q->where('tahun_ajaran', $tahun)
                  ->where('semester', $semester);
            })
            ->whereHas('penilaian')
            ->exists();

    } 
    // Kalau belum pilih filter → cek semua semester
    else {

        $item->sudah_dinilai = $item->siswaSemester()
            ->whereHas('penilaian')
            ->exists();
    }

    return $item;
});

    $listTahun = TahunAjaran::select('tahun_ajaran')
                    ->distinct()
                    ->get();

    return view('penilaian_X', compact('siswa', 'listTahun'));
}


public function penilaian_siswaXI(Request $request)
{
    $tahun = $request->tahun_ajaran;
    $semester = $request->semester;

    $query = Siswa::with([
        'siswaSemester.kelasRelasi',
        'siswaSemester.penilaian'
    ])
    ->whereHas('siswaSemester.kelasRelasi', function ($q) {
        $q->where('nama_kelas', 'LIKE', 'XI.%');
    });

    // FILTER hanya jika tahun & semester dipilih
    if (!empty($tahun) && !empty($semester)) {

        $query->whereHas('siswaSemester', function ($q) use ($tahun, $semester) {
            $q->whereHas('tahunAjaran', function ($t) use ($tahun, $semester) {
                $t->where('tahun_ajaran', $tahun)
                  ->where('semester', $semester);
            });
        });
    }

    $siswa = $query->paginate(10)->withQueryString();

    $siswa->getCollection()->transform(function ($item) use ($tahun, $semester) {

        if (!empty($tahun) && !empty($semester)) {

            $item->sudah_dinilai = $item->siswaSemester()
                ->whereHas('tahunAjaran', function ($q) use ($tahun, $semester) {
                    $q->where('tahun_ajaran', $tahun)
                      ->where('semester', $semester);
                })
                ->whereHas('penilaian')
                ->exists();

        } else {

            $item->sudah_dinilai = $item->siswaSemester()
                ->whereHas('penilaian')
                ->exists();
        }

        return $item;
    });

    $listTahun = TahunAjaran::select('tahun_ajaran')
                    ->distinct()
                    ->get();

    return view('penilaian_XI', compact('siswa', 'listTahun'));
}


    // Penilaian kelas XII
   public function penilaian_siswaXII(Request $request)
{
    $tahun = $request->tahun_ajaran;
    $semester = $request->semester;

    $query = Siswa::with([
        'siswaSemester.kelasRelasi',
        'siswaSemester.penilaian'
    ])
    ->whereHas('siswaSemester.kelasRelasi', function ($q) {
        $q->where('nama_kelas', 'LIKE', 'XII.%');
    });

    // FILTER hanya jika tahun & semester dipilih
    if (!empty($tahun) && !empty($semester)) {

        $query->whereHas('siswaSemester', function ($q) use ($tahun, $semester) {
            $q->whereHas('tahunAjaran', function ($t) use ($tahun, $semester) {
                $t->where('tahun_ajaran', $tahun)
                  ->where('semester', $semester);
            });
        });
    }

    $siswa = $query->paginate(10)->withQueryString();

    $siswa = $query->paginate(10)->withQueryString();

    $siswa->getCollection()->transform(function ($item) use ($tahun, $semester) {

        if (!empty($tahun) && !empty($semester)) {

            $item->sudah_dinilai = $item->siswaSemester()
                ->whereHas('tahunAjaran', function ($q) use ($tahun, $semester) {
                    $q->where('tahun_ajaran', $tahun)
                      ->where('semester', $semester);
                })
                ->whereHas('penilaian')
                ->exists();

        } else {

            $item->sudah_dinilai = $item->siswaSemester()
                ->whereHas('penilaian')
                ->exists();
        }

        return $item;
    });

    $listTahun = TahunAjaran::select('tahun_ajaran')
                    ->distinct()
                    ->get();

    return view('penilaian_XII', compact('siswa', 'listTahun'));
}



   public function add_nilai(Request $request, $id)
    {
        $tahun = $request->tahun_ajaran;
        $semester = $request->semester;

        $siswa = Siswa::findOrFail($id);

        $query = SiswaSemester::where('id_siswa', $id);

        // Jika tahun & semester dipilih
        if (!empty($tahun) && !empty($semester)) {
            $query->whereHas('tahunAjaran', function ($q) use ($tahun, $semester) {
                $q->where('tahun_ajaran', $tahun)
                ->where('semester', $semester);
            });
        }

        $siswaSemester = $query->orderBy('id_siswa_smt', 'desc')->first();

        if (!$siswaSemester) {
            abort(404, 'Data semester tidak ditemukan');
        }

        $kriteria = Kriteria::all();

        return view('add_nilai', compact('siswa', 'kriteria', 'siswaSemester'));
    }


    public function storeSiswa(Request $request)
    {
        $request->validate([
            'id_siswa_smt' => 'required|exists:siswa_semester,id_siswa_smt',
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|between:0,100'
        ]);

        $id_siswa_smt = $request->id_siswa_smt;

        // 🔥 Hapus dulu jika sudah ada nilai sebelumnya (opsional tapi disarankan)
        Penilaian::where('id_siswa_smt', $id_siswa_smt)->delete();

        // Simpan setiap nilai berdasarkan kriteria
        foreach ($request->nilai as $id_kriteria => $nilai) {

            Penilaian::create([
                'id_siswa_smt' => $id_siswa_smt,
                'id_kriteria'  => $id_kriteria,
                'nilai'        => str_replace(',', '.', $nilai),
                'id_guru'      => auth()->user()->guru->id
            ]);
        }

        $user = auth()->user();

        if ($user->role == 'tim_penilai_1') {
            return redirect('penilaian_siswa/X')
                ->with('status', 'Nilai siswa berhasil disimpan!');
        }

        if ($user->role == 'tim_penilai_2') {
            return redirect('penilaian_siswa/XI')
                ->with('status', 'Nilai siswa berhasil disimpan!');
        }

        if ($user->role == 'tim_penilai_3') {
            return redirect('penilaian_siswa/XII')
                ->with('status', 'Nilai siswa berhasil disimpan!');
        }
    }

} 