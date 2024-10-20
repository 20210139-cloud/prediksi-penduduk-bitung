<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;
    protected $table = 'data_penduduk';
    // Tentukan kolom yang dapat diisi secara massal (mass assignment)
    protected $fillable = [
        'tahun',
        'x1_laki_laki',
        'x2_perempuan',
        'y_jumlah_penduduk',
    ];
}