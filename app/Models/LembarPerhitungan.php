<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LembarPerhitungan extends Model
{
    use HasFactory;

    protected $table = 'lembar_perhitungans';

    protected $fillable = [
        'nama_lembar',
        'periode',
    ];

    public function pesertas()
    {
        return $this->hasMany(Peserta::class, 'lembar_perhitungan_id');
    }
}