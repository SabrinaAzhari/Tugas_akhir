<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaSemester extends Model
{
    protected $table = 'siswa_semester';
    protected $primaryKey = 'id_siswa_smt';

    protected $fillable = [
        'id_siswa',
        'id_tingkat',
        'id_tahun_ajaran'
    ];

    // Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id'
        );
    }

    // Relasi ke tingkat
    public function tingkat()
    {
        return $this->belongsTo(
            Tingkat::class,
            'id_tingkat',
            'id_tingkat'
        );
    }

    // Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'id_tahun_ajaran',
            'id_tahun_ajaran'
        );
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function kelasRelasi()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_siswa_smt');
    }

}
