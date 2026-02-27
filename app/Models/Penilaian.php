<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'id_siswa_smt',
        'id_kriteria',
        'nilai',
        'id_guru'

    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    public function siswaSemester()
    {
        return $this->belongsTo(SiswaSemester::class, 'id_siswa_smt');
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

}

