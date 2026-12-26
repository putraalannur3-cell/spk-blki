<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peserta;

class PesertaSeeder extends Seeder
{
    public function run(): void
    {
        // Memasukkan data awal peserta ke database
        Peserta::create([
            'no_registrasi' => 'BSM-2026-001',
            'nama' => 'AATHIRAH DWI YUSNIYYAH',
            'c1_presensi' => 15,
            'c2_disiplin' => 20,
            'c3_prakarsa' => 25,
            'c4_kerja_sama' => 28,
            'c5_teori' => 25,
            'c6_praktek' => 65,
        ]);

        Peserta::create([
            'no_registrasi' => 'BSM-2026-002',
            'nama' => 'ANNISA ATUL NINDA',
            'c1_presensi' => 12,
            'c2_disiplin' => 22,
            'c3_prakarsa' => 24,
            'c4_kerja_sama' => 25,
            'c5_teori' => 28,
            'c6_praktek' => 60,
        ]);

        Peserta::create([
            'no_registrasi' => 'BSM-2026-003',
            'nama' => 'ARBAIYAH',
            'c1_presensi' => 15,
            'c2_disiplin' => 25,
            'c3_prakarsa' => 28,
            'c4_kerja_sama' => 30,
            'c5_teori' => 26,
            'c6_praktek' => 68,
        ]);
    }
}