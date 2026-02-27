<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengunjung;
use App\Models\Kriteria;
use App\Models\Guru;
use App\Models\Tingkat;
use App\Models\Siswa;
use App\Models\Hasil_siswa;
use App\Models\HasilTopsis;
use App\Models\TahunAjaran;



class SekolahController extends Controller
{

    public function halamanlogin()
    {
         // Kirim ke view
        return view('sesi/login', []);
    }

    function postlogin(request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ],[
            'email.required'=> 'Email Wajib Di Isi',
            'password.required'=> 'Password Wajib Di Isi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request -> password,
        ];
    if (Auth::attempt($infologin)) {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return redirect('home');
        } elseif ($role == 'kepala_sekolah') {
            return redirect('home');
        } elseif ($role == 'tim_penilai_1') {
            return redirect('home');
        } elseif ($role == 'tim_penilai_2') {
            return redirect('home');
        } elseif ($role == 'tim_penilai_3') {
            return redirect('home');
        } else {
            return redirect('/')->withErrors('Role tidak dikenali')->withInput();
        }
    } else {
        return redirect('/')->withErrors('Username dan password yang dimasukan tidak sesuai')->withInput();
    }
    }


    public function home()
    {
        return view('home');
    }

    

    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'berhasil logout');
    }

   

     


    public function data_kriteria()
    {
    $kriteria = Kriteria::paginate(10);
    return view('data_kriteria', compact('kriteria'));
    }

    public function add_kriteria()
    {
        return view('add_kriteria');
    }

    public function addprocesskriteria(Request $request)
    {
    // 1. Ganti koma ke titik
    $request->merge([
        'bobot' => str_replace(',', '.', $request->bobot)
    ]);

    $validated = $request->validate([
        'kode_kriteria' => 'required|string',
        'nama_kriteria' => 'required|string',
        'bobot'         => 'required|numeric',
        'jenis'         => 'required|string'
    ]);

    DB::transaction(function () use ($validated) {

        // 2. Insert kriteria baru
        DB::table('kriteria')->insert([
            'kode_kriteria' => $validated['kode_kriteria'],
            'nama_kriteria' => $validated['nama_kriteria'],
            'bobot'         => round($validated['bobot'], 3),
            'jenis'         => $validated['jenis']
        ]);

        // 3. Ambil total bobot SEMUA kriteria
        $totalBobot = DB::table('kriteria')->sum('bobot');

        // 4. Normalisasi bobot agar total = 1
        $kriteria = DB::table('kriteria')->get();

        foreach ($kriteria as $k) {
            $bobotNormalisasi = $k->bobot / $totalBobot;

            DB::table('kriteria')
                ->where('id', $k->id)
                ->update([
                    'bobot' => round($bobotNormalisasi, 3)
                ]);
        }
    });

    return redirect('dt_kriteria')
        ->with('status', 'Data Kriteria Berhasil Ditambah & Bobot Dinormalisasi!');
    }


   
    public function edit_kriteria($id)
    {
        $kriteria = DB::table('kriteria')->where('id', $id)->first();
        return view('edit_kriteria', compact('kriteria'));
    }
     
    public function editprocesskriteria(Request $request, $id)
    {
    // 1. ganti koma ke titik
    $request->merge([
        'bobot' => str_replace(',', '.', $request->bobot)
    ]);

    // 2. validasi
    $validated = $request->validate([
        'kode_kriteria' => 'required|string|max:255',
        'nama_kriteria' => 'required|string|max:255',
        'bobot'         => 'required|numeric|min:0.001',
        'jenis'         => 'required|in:benefit,cost',
    ]);

    DB::transaction(function () use ($validated, $id) {

        // 3. update kriteria yang diedit (nilai kepentingan)
        DB::table('kriteria')->where('id', $id)->update([
            'kode_kriteria' => $validated['kode_kriteria'],
            'nama_kriteria' => $validated['nama_kriteria'],
            'bobot'         => round($validated['bobot'], 3),
            'jenis'         => $validated['jenis'],
        ]);

        // 4. ambil semua kriteria
        $kriteria = DB::table('kriteria')->get();

        // 5. total bobot
        $totalBobot = $kriteria->sum('bobot');

        // 6. normalisasi agar total = 1
        foreach ($kriteria as $k) {
            DB::table('kriteria')
                ->where('id', $k->id)
                ->update([
                    'bobot' => round($k->bobot / $totalBobot, 3)
                ]);
        }
    });

    return redirect('dt_kriteria')
        ->with('status', 'Data Kriteria Berhasil Diupdate & Bobot Dinormalisasi!');
    }

    public function delete_kriteria($id)
    {
    DB::transaction(function () use ($id) {

        // 1. Hapus kriteria
        DB::table('kriteria')->where('id', $id)->delete();

        // 2. Ambil sisa kriteria
        $kriteria = DB::table('kriteria')->get();

        // 3. Cegah error jika data kosong
        if ($kriteria->count() == 0) {
            return;
        }

        // 4. Hitung total bobot
        $totalBobot = $kriteria->sum('bobot');

        // 5. Normalisasi ulang agar total = 1
        foreach ($kriteria as $k) {
            DB::table('kriteria')
                ->where('id', $k->id)
                ->update([
                    'bobot' => round($k->bobot / $totalBobot, 3)
                ]);
        }
    });

    return redirect('dt_kriteria')
        ->with('status', 'Data Kriteria Berhasil Dihapus & Bobot Dinormalisasi!');
    }









    public function data_guru()
    {
    $guru = Guru::paginate(10);
    return view('data_guru', compact('guru'));
    }

    public function add_guru()
    {
        return view('add_guru');
    }

    public function addprocessguru(Request $request)
    {
        $validated = $request->validate([
        'nama_guru'      => 'required|string',   // VARCHAR di DB
        'nuptk'          => 'required|numeric',
        'mata_pelajaran'  => 'required|string'
    ]);

        DB::table('guru')->insert([
        'nama_guru'     => $validated['nama_guru'],
        'nuptk'         => $validated['nuptk'],
        'mata_pelajaran' => $validated['mata_pelajaran']
    ]);
        return redirect('dt_guru')->with('status', 'Data Guru Berhasil Di Tambah!');
    }

    public function edit_guru($id)
    {
        $guru = DB::table('guru')->where('id', $id)->first();
        return view('edit_guru', compact('guru'));
    }

    public function editprocessguru(request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nuptk' => 'required|numeric',
            'mata_pelajaran' => 'required|string',
        ]);


        DB::table('guru')->where('id', $id)->update([
            'nama_guru' => $request->input('nama_guru'),
            'nuptk' => $request->input('nuptk'),
            'mata_pelajaran' => $request->input('mata_pelajaran'),
        ]);

        return redirect('dt_guru')->with('status', 'Data Guru Berhasil Di update!');
    }

    public function delete_guru($id)
    {
        DB::table('guru')->where('id', $id)->delete();
        return redirect('dt_guru')->with('status', 'Data Guru Berhasil Di hapus!');
    }






    //CONTROLLER  DATA SISWA

       public function data_siswa(Request $request)
{
    $query = Siswa::query();

    // FILTER BERDASARKAN RELASI
    $query->whereHas('siswaSemester', function ($q) use ($request) {

        if ($request->filled('tahun_ajaran')) {
            $q->whereHas('tahunAjaran', function ($sub) use ($request) {
                $sub->where('tahun_ajaran', $request->tahun_ajaran);
            });
        }

        if ($request->filled('semester')) {
            $q->whereHas('tahunAjaran', function ($sub) use ($request) {
                $sub->where('semester', $request->semester);
            });
        }

        if ($request->filled('nama_tingkat')) {
            $q->whereHas('tingkat', function ($sub) use ($request) {
                $sub->where('nama_tingkat', $request->nama_tingkat);
            });
        }
    });

    // 🔥 INI BAGIAN PENTING
    $query->with([
        'siswaSemester' => function ($q) use ($request) {

            if ($request->filled('tahun_ajaran')) {
                $q->whereHas('tahunAjaran', function ($sub) use ($request) {
                    $sub->where('tahun_ajaran', $request->tahun_ajaran);
                });
            }

            if ($request->filled('semester')) {
                $q->whereHas('tahunAjaran', function ($sub) use ($request) {
                    $sub->where('semester', $request->semester);
                });
            }

            if ($request->filled('nama_tingkat')) {
                $q->whereHas('tingkat', function ($sub) use ($request) {
                    $sub->where('nama_tingkat', $request->nama_tingkat);
                });
            }
        },
        'siswaSemester.kelas',
        'siswaSemester.tahunAjaran',
        'siswaSemester.tingkat'
    ]);

    
      
    $siswa = $query->paginate(10)->withQueryString();

    $listTahun = TahunAjaran::select('tahun_ajaran')
        ->distinct()
        ->orderBy('tahun_ajaran', 'desc')
        ->get();

    $listSemester = TahunAjaran::select('semester')
        ->distinct()
        ->get();

    $listTingkat = Tingkat::orderBy('nama_tingkat')->get();

    return view('data_siswa', compact(
        'siswa',
        'listTahun',
        'listSemester',
        'listTingkat'
    ));
}


    // CONTROLER ADD SISWA


    public function add_siswa()
    {
        $kelas = DB::table('kelas')->get();
        $tingkat = DB::table('tingkat')->get();
        $tahunAjaran = DB::table('tahun_ajaran')->get();
        $siswa = DB::table('siswa')->get();

        return view('add_siswa', compact('kelas','tingkat','tahunAjaran','siswa'));
    }

    public function addprocesssiswa(Request $request)
    {
        $request->validate([
            'nis'          => 'required|numeric',
            'kelas'        => 'required',
            'tahun_ajaran' => 'required',
            'semester'     => 'required',
        ]);

        // ==========================
        // 1. CEK SISWA
        // ==========================
        $siswa = DB::table('siswa')
            ->where('nis', $request->nis)
            ->first();

        if (!$siswa) {

            $request->validate([
                'nama_siswa' => 'required|string|max:255',
                'alamat'     => 'required|string',
            ]);

            $idSiswa = DB::table('siswa')->insertGetId([
                'nama_siswa' => $request->nama_siswa,
                'nis'        => $request->nis,
                'alamat'     => $request->alamat,
            ]);

        } else {
            $idSiswa = $siswa->id;
        }

        // ==========================
        // 2. AMBIL ID KELAS
        // ==========================
        $idKelas = DB::table('kelas')
            ->where('nama_kelas', $request->kelas)
            ->value('id_kelas');

        // ==========================
        // 3. AMBIL ID TINGKAT
        // ==========================
        if (str_starts_with($request->kelas, 'XII')) {
            $tingkat = 'XII';
        } elseif (str_starts_with($request->kelas, 'XI')) {
            $tingkat = 'XI';
        } else {
            $tingkat = 'X';
        }

        $idTingkat = DB::table('tingkat')
            ->where('nama_tingkat', $tingkat)
            ->value('id_tingkat');

        // ==========================
        // 4. AMBIL ID TAHUN AJARAN
        // ==========================
        $idTahunAjaran = DB::table('tahun_ajaran')
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->value('id_tahun_ajaran');

        // ==========================
        // 5. CEK DUPLIKAT
        // ==========================
        $cek = DB::table('siswa_semester')
            ->where('id_siswa', $idSiswa)
            ->where('id_tahun_ajaran', $idTahunAjaran)
            ->exists();

        if ($cek) {
            return back()->with('error', 'Siswa sudah terdaftar di periode ini!');
        }

        // ==========================
        // 6. INSERT KE SISWA_SEMESTER
        // ==========================
        DB::table('siswa_semester')->insert([
            'id_siswa'        => $idSiswa,
            'id_kelas'        => $idKelas, //  sekarang kelas ikut semester
            'id_tingkat'      => $idTingkat,
            'id_tahun_ajaran' => $idTahunAjaran,
        ]);

        return redirect('dt_siswa')
            ->with('status', 'Data siswa berhasil ditambahkan');
    }

    public function getSiswa($nis)
    {
        $siswa = DB::table('siswa')
                    ->where('nis', $nis)
                    ->first();

        if (!$siswa) {
            return response()->json([
                'status' => false,
                'message' => 'Siswa tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => $siswa
        ]);
    }




    //     //CONTROLLER EDIT SISWA
    public function edit_siswa($id)
    {
        $siswa = DB::table('siswa')->where('id', $id)->first();

        $kelas = DB::table('kelas')->get();
        $tahunAjaran = DB::table('tahun_ajaran')->get();

        // ambil semester terbaru siswa
        $siswaSemester = DB::table('siswa_semester')
            ->where('id_siswa', $id)
            ->orderByDesc('id_siswa_smt')
            ->first();

        return view('edit_siswa', compact(
            'siswa',
            'kelas',
            'tahunAjaran',
            'siswaSemester'
        ));
    }


    public function editprocesssiswa(Request $request, $id)
{
    $validated = $request->validate([
        'nama_siswa'      => 'required|string|max:255',
        'nis'             => 'required|numeric',
        'id_kelas'        => 'required|exists:kelas,id_kelas',
        'id_tahun_ajaran' => 'required|exists:tahun_ajaran,id_tahun_ajaran',
        'alamat'          => 'required|string|max:255',
    ]);

    // ==========================
    // UPDATE TABEL SISWA
    // ==========================
    DB::table('siswa')->where('id', $id)->update([
        'nama_siswa' => $validated['nama_siswa'],
        'nis'        => $validated['nis'],
        'alamat'     => $validated['alamat'],
    ]);

    // ==========================
    // CARI DATA KELAS
    // ==========================
    $kelas = DB::table('kelas')
        ->where('id_kelas', $validated['id_kelas'])
        ->first();

    if (!$kelas) {
        return back()->with('error', 'Kelas tidak ditemukan!');
    }

    // Tentukan tingkat berdasarkan nama kelas
    $tingkatNama = str_starts_with($kelas->nama_kelas, 'X.') ? 'X' :
        (str_starts_with($kelas->nama_kelas, 'XI.') ? 'XI' : 'XII');

    $idTingkat = DB::table('tingkat')
        ->where('nama_tingkat', $tingkatNama)
        ->value('id_tingkat');

    // ==========================
    // AMBIL SEMESTER TERAKHIR
    // ==========================
    $siswaSemester = DB::table('siswa_semester')
        ->where('id_siswa', $id)
        ->orderByDesc('id_siswa_smt')
        ->first();

    if ($siswaSemester) {

        // ==========================
        // UPDATE SEMESTER TERAKHIR SAJA
        // ==========================
        DB::table('siswa_semester')
            ->where('id_siswa_smt', $siswaSemester->id_siswa_smt)
            ->update([
                'id_kelas'        => $validated['id_kelas'],
                'id_tingkat'      => $idTingkat,
                'id_tahun_ajaran' => $validated['id_tahun_ajaran'],
            ]);

    } else {

        // ==========================
        // JIKA BELUM ADA DATA SEMESTER
        // ==========================
        DB::table('siswa_semester')->insert([
            'id_siswa'        => $id,
            'id_kelas'        => $validated['id_kelas'],
            'id_tingkat'      => $idTingkat,
            'id_tahun_ajaran' => $validated['id_tahun_ajaran'],
        ]);
    }

    return redirect('dt_siswa')
        ->with('status', 'Data Siswa Berhasil Diupdate');
}



    public function delete_siswa($id)
    {
        DB::table('siswa_semester')->where('id_siswa', $id)->delete();
        DB::table('siswa')->where('id', $id)->delete();

        return redirect('dt_siswa')->with('status', 'Data Siswa Berhasil Dihapus!');
    }





    public function data_hitung()
    {
            
        return view('data_hitung');
    }


    public function hasil_seleksi_siswa(Request $request)
    {
        // Ambil data dropdown dulu (SELALU dikirim ke view)
        $listTahun = TahunAjaran::select('tahun_ajaran')->distinct()->get();
        $listSemester = TahunAjaran::select('semester')->distinct()->get();
        $listTingkat = Tingkat::all();

        // Default kosong
        $hasil_topsis = collect();

        // Jalankan query HANYA jika semua filter sudah dipilih
        if (
            $request->filled('tahun_ajaran') &&
            $request->filled('semester') &&
            $request->filled('nama_tingkat')
        ) {

        $hasil_topsis = HasilTopsis::with([
                'siswa',
                'siswa.siswaSemester' => function ($q) use ($request) {
                    $q->whereHas('tahunAjaran', function ($ta) use ($request) {
                        $ta->where('tahun_ajaran', $request->tahun_ajaran)
                        ->where('semester', $request->semester);
                    })
                    ->whereHas('tingkat', function ($t) use ($request) {
                        $t->where('nama_tingkat', $request->nama_tingkat);
                    })
                    ->with('kelasRelasi'); // ⬅ penting
                }
            ])
            ->whereHas('siswa.siswaSemester', function ($q) use ($request) {

                $q->whereHas('tahunAjaran', function ($ta) use ($request) {
                    $ta->where('tahun_ajaran', $request->tahun_ajaran)
                    ->where('semester', $request->semester);
                });

                $q->whereHas('tingkat', function ($t) use ($request) {
                    $t->where('nama_tingkat', $request->nama_tingkat);
                });

            })
            ->orderBy('peringkat', 'asc')
            ->paginate(100)
            ->withQueryString();    
        }

        return view('hasil_seleksi_siswa', compact(
            'hasil_topsis',
            'listTahun',
            'listSemester',
            'listTingkat'
        ));
    }

}