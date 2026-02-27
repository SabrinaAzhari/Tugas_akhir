<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria'; // nama tabel di database
    protected $fillable = ['nama_kriteria', 'bobot'];
}
