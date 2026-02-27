<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tingkat extends Model
{
    protected $table = 'tingkat';
    protected $primaryKey = 'id_tingkat';

    
    public $incrementing = false;   
    protected $keyType = 'string';  

    protected $fillable = [
        'nama_tingkat'
    ];

    // Relasi ke siswa_semester
    public function siswaSemester()
    {
        return $this->hasMany(
            SiswaSemester::class,
            'id_tingkat',
            'id_tingkat'
        );
    }
}
