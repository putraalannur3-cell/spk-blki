<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional tapi disarankan)
    protected $table = 'pesertas';

    // Mass Assignment: Kolom yang diizinkan untuk diisi data
    protected $fillable = [
        'no_registrasi',
        'nama',
        'c1_presensi',
        'c2_disiplin',
        'c3_prakarsa',
        'c4_kerja_sama',
        'c5_teori',
        'c6_praktek',
        'skor_akhir',
    ];
}