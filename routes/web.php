<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\VisitorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware(['guest'])->group(function() {
    Route::get('/', [SekolahController::class, 'halamanlogin'])->name('login');
Route::post('postlogin', [SekolahController::class, 'postlogin'])->name('postlogin');
});


Route::middleware(['auth','userAkses:admin,tim_penilai_1,tim_penilai_2,tim_penilai_3,kepala_sekolah'])
    ->group(function () {

    Route::get('/home', [SekolahController::class, 'home'])->name('home');
    Route::get('/logout', [SekolahController::class, 'logout'])->name('logout');
});








Route::get('dt_kriteria', [SekolahController::class, 'data_kriteria'])
->middleware(['auth','userAkses:admin']);

Route::get('add_kriteria', [SekolahController::class, 'add_kriteria']);

Route::post('dt_kriteria', [SekolahController::class, 'addprocesskriteria']);

Route::get('edit_kriteria/{id}', [SekolahController::class, 'edit_kriteria']);

Route::patch('dt_kriteria/{id}', [SekolahController::class, 'editprocesskriteria']);

Route::delete('dt_kriteria/{id}', [SekolahController::class, 'delete_kriteria']);


Route::get('dt_guru', [SekolahController::class, 'data_guru'])
->middleware(['auth','userAkses:admin']);

Route::get('add_guru', [SekolahController::class, 'add_guru']);

Route::post('dt_guru', [SekolahController::class, 'addprocessguru']);

Route::get('edit_guru/{id}', [SekolahController::class, 'edit_guru']);

Route::patch('dt_guru/{id}', [SekolahController::class, 'editprocessguru']);

Route::delete('dt_guru/{id}', [SekolahController::class, 'delete_guru']);


Route::get('dt_siswa', [SekolahController::class, 'data_siswa'])
->middleware(['auth','userAkses:admin']);

Route::get('add_siswa', [SekolahController::class, 'add_siswa']);

Route::post('dt_siswa', [SekolahController::class, 'addprocesssiswa']);

Route::get('get_siswa/{nis}', [SekolahController::class, 'getSiswa']);

Route::get('edit_siswa/{id}', [SekolahController::class, 'edit_siswa']);

Route::patch('dt_siswa/{id}', [SekolahController::class, 'editprocesssiswa']);

Route::delete('dt_siswa/{id}', [SekolahController::class, 'delete_siswa']);




// Penilaian Kelas X
Route::get('penilaian_siswa/X', [PenilaianController::class, 'penilaian_siswaX'])
    ->middleware(['auth','cekrole:tim_penilai_1']);

// Penilaian Kelas XI
Route::get('penilaian_siswa/XI', [PenilaianController::class, 'penilaian_siswaXI'])
    ->middleware(['auth','cekrole:tim_penilai_2']);

// Penilaian Kelas XII
Route::get('penilaian_siswa/XII', [PenilaianController::class, 'penilaian_siswaXII'])
    ->middleware(['auth','cekrole:tim_penilai_3']);


Route::get('add_nilai/{id}', [PenilaianController::class, 'add_nilai']);
Route::post('/p_siswa/store', [PenilaianController::class, 'storeSiswa']);



Route::get('d_hitung', [PerhitunganController::class, 'data_hitung'])   ->name('perhitungan.hitung')
->middleware(['auth','userAkses:admin,tim_penilai_1,tim_penilai_2,tim_penilai_3,kepala_sekolah']);
Route::get('hitung/X', [PerhitunganController::class, 'X']);
Route::get('hitung/XI', [PerhitunganController::class, 'XI']);
Route::get('hitung/XII', [PerhitunganController::class, 'XII']);



Route::get('ha_seleksi', [SekolahController::class, 'hasil_seleksi_siswa'])
->middleware(['auth','userAkses:admin,tim_penilai_1,tim_penilai_2,tim_penilai_3,kepala_sekolah']);

