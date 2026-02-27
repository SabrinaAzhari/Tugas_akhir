<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'id_tahun_ajaran';

        public $incrementing = false;  
    protected $keyType = 'string';  

    protected $fillable = [
        'semester',
        'tahun_ajaran',
        'aktif'
    ];

    // Relasi ke siswa_semester
    public function siswaSemester()
    {
        return $this->hasMany(
            SiswaSemester::class,
            'id_tahun_ajaran',
            'id_tahun_ajaran'
        );
    }
}