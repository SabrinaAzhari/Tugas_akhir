<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Pengunjung;
use App\Models\Pengunjung_tahun;
use Illuminate\Support\Facades\DB;


class pengunjungController extends Controller
{
    public function index()
    {
        $countPengunjung = $this->countdata('pengunjung');
        $countPengunjungBulanIni = $this->countdataBulanIni('pengunjung');
        $countPengunjungTahunIni = $this->countdataTahunIni('pengunjung');
        // Ambil semua tahun dari tabel tahun_pengunjung
        $tahun_pengunjung = Pengunjung_tahun::all();

        // Kirim ke view
        return view('home', [
            'countPengunjung' => $countPengunjung,
            'countPengunjungBulanIni' => $countPengunjungBulanIni,
            'countPengunjungTahunIni' => $countPengunjungTahunIni
        ]);
    }

    public function halamanlogin()
    {
        return view("sesi/login");
    }

    public function postlogin(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect('/home');
        }
        return redirect('home');
    }


    public function home()
    {
        return view('home');
    }

    public function countdataBulanIni($table)
    {

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;


        return DB::table($table)
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->count();
    }

    public function countdataTahunIni($table)
    {
        $currentYear = Carbon::now()->year; // Ambil tahun saat ini

        return DB::table($table)
            ->whereYear('tanggal', $currentYear) // Menghitung berdasarkan tahun saat ini
            ->count();
    }

    public function countdata($table)
    {
        return DB::table($table)->count();
    }




    public function data_pengunjung()
{
    // Ambil semua tahun dari tabel tahun_pengunjung
    $tahun_pengunjung = Pengunjung_tahun::all();

    // Ambil data pengunjung dengan paginasi 5 data per halaman menggunakan paginate()
    $pengunjung = DB::table('pengunjung')->paginate(5);

    // Kirimkan data ke view
    return view('data_pengunjung', [
        'tahun_pengunjung' => $tahun_pengunjung,
        'pengunjung' => $pengunjung
    ]);
}


    // public function cetak_pengunjung()
    // {

    //     $pengunjung = DB::table('pengunjung')->get();

    //     //return $pengunjung;
    //     return view('cetak_pengunjung', ['pengunjung' =>  $pengunjung]);
    // }
    public function cetak_pengunjung(Request $request)
{
    // Ambil tahun dari query string
    $year = $request->input('year');

    // Validasi input tahun
    if (!$year) {
        return redirect()->back()->with('error', 'Tahun harus dipilih!');
    }

    // Ambil data pengunjung yang tanggalnya sesuai dengan tahun yang dipilih
    $pengunjung = DB::table('pengunjung')  // Nama tabel diperbaiki menjadi 'pengunjung'
        ->whereYear('tanggal', $year)
        ->get();

    // Kirim data pengunjung dan tahun ke view
    return view('cetak_pengunjung', [
        'pengunjung' => $pengunjung,
        'year' => $year
    ]);
}



    public function add_pengunjung()
    {
        return view('add_pengunjung');
    }


    public function addprocess(request $request)
    {

        $data['tanggal'] = date('Y-m-d', strtotime($request->tanggal));
        DB::table('pengunjung')->insert([
            'nama' => $request->nama,
            'tanggal' => $request->tanggal,
            'asal' => $request->asal,
            'tujuan' => $request->tujuan,
            'email' => $request->email,
            'no_hp' => $request->no_hp

        ]);

        return redirect('pengunjung')->with('status', 'Data Pengunjung Berhasil Di Tambah!');
    }

    public function edit_pengunjung($id)
    {
        $pengunjung = DB::table('pengunjung')->where('id', $id)->first();
        return view('edit_pengunjung', compact('pengunjung'));
    }

    public function editprocess(request $request, $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'asal' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'tujuan' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email',
            'no_hp' => 'required|digits:12|regex:/^[0-9]+$/',
        ]);


        DB::table('pengunjung')->where('id', $id)->update([
            'nama' => $request->input('nama'),
            'tanggal' => $request->input('tanggal'),
            'asal' => $request->input('asal'),
            'tujuan' => $request->input('tujuan'),
            'email' => $request->input('email'),
            'no_hp' => $request->input('no_hp'),
        ]);

        return redirect('pengunjung')->with('status', 'Data Pengunjung Berhasil Di update!');
    }

    public function delete_pengunjung($id)
    {
        DB::table('pengunjung')->where('id', $id)->delete();
        return redirect('pengunjung')->with('status', 'Data Pengunjung Berhasil Di hapus!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login')->with('success', 'berhasil logout');
    }

    public function cetak_form()
    {
        return view('cetak_form');
    }

    public function cetakdatapertanggal($tglawal, $tglakhir)
    {
        //dd(["Tanggal Awal : " . $tglawal, "Tanggal Akhir : " . $tglakhir]);

        $cetakpertanggal = Pengunjung::whereBetween('tanggal', [$tglawal, $tglakhir])->get();
        return view('cetak_pengunjung_pertanggal', compact('cetakpertanggal'));
    }
    public function cetak(Request $request)
    {
        // Ambil tahun dari query string
        $year = $request->input('year');

        // Validasi input tahun
        if (!$year) {
            return redirect()->back()->with('error', 'Tahun harus dipilih!');
        }

        // Ambil data pengunjung yang tanggalnya sesuai dengan tahun yang dipilih
        $pengunjung = DB::table('pengunjungs')
            ->whereYear('tanggal', $year)
            ->get();

        // Kirim data pengunjung dan tahun ke view
        return view('Cetak_pengunjung', [
            'pengunjung' => $pengunjung,
            'year' => $year
        ]);
    }
}
