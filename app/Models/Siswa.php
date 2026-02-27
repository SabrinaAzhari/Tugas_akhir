<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_siswa',
        'nis',
        'id_kelas',
        'alamat'
    ];
    
    // Relasi ke siswa_semester
    public function siswaSemester()
    {
        return $this->hasMany(SiswaSemester::class, 'id_siswa')
                    ->orderByDesc('id_siswa_smt');
    }

    public function kelasRelasi()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'siswa_id');
    }

    }
