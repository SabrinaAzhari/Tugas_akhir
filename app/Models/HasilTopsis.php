<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilTopsis extends Model
{
    

    protected $table = 'hasil_topsis';

    protected $fillable = [
    'id_siswa_smt',
    'nilai_preferensi',
    'peringkat',
    'd_plus',
    'd_minus'
   
    ];

    protected $casts = [
        'nilai_preferensi' => 'decimal:5',
    ];

     public function siswaSemester()
    {
        return $this->belongsTo(SiswaSemester::class, 'id_siswa_smt');
    }

    // relasi siswa lewat siswaSemester
    public function siswa()
    {
        return $this->hasOneThrough(
            Siswa::class,
            SiswaSemester::class,
            'id_siswa_smt', // FK di siswa_semester (menghubungkan ke hasil_topsis)
            'id',           // PK di siswa
            'id_siswa_smt', // FK di hasil_topsis
            'id_siswa'      // FK di siswa_semester ke siswa
        );
    }


}
