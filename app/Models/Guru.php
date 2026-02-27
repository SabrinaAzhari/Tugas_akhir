<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'nama_guru',
        'nuptk',
        'mata_pelajaran',
        'id_user',
        'id_tingkat'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    //relasi ke tingkat
    public function tingkat()
    {
        return $this->belongsTo(Tingkat::class, 'id_tingkat', 'id_tingkat');
    }

    //relasi ke penilaian
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_guru');
    }
}
