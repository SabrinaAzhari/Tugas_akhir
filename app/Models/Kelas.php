<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas'
    ];

    // Relasi ke siswa
    public function siswa()
    {
        return $this->hasMany(
            Siswa::class,
            'id_kelas',
            'id_kelas'
        );
    }

    public function siswaSemester()
    {
        return $this->hasMany(SiswaSemester::class, 'id_kelas');
    }
}