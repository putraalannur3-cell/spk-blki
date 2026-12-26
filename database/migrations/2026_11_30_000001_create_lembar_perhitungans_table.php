<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel lembar_perhitungans hanya jika belum ada (aman jika migrate diulang)
        if (!Schema::hasTable('lembar_perhitungans')) {
            Schema::create('lembar_perhitungans', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->id();
                $table->string('nama_lembar'); // Contoh: Kejuruan Bisnis & Manajemen
                $table->string('periode')->nullable(); // Contoh: Angkatan I - 2026
                $table->timestamps();
            });
        }

        // 2. Deteksi otomatis nama tabel peserta (pesertas atau peserta)
        $tabelPeserta = Schema::hasTable('pesertas')
            ? 'pesertas'
            : (Schema::hasTable('peserta') ? 'peserta' : null);

        if ($tabelPeserta) {
            // Tambahkan kolom lembar_perhitungan_id dengan index (tanpa rigid FK agar aman dari errno 150)
            if (!Schema::hasColumn($tabelPeserta, 'lembar_perhitungan_id')) {
                Schema::table($tabelPeserta, function (Blueprint $table) {
                    $table->unsignedBigInteger('lembar_perhitungan_id')->nullable()->index()->after('id');
                });
            }

            // 3. Pastikan minimal ada 1 lembar default, lalu pindahkan data peserta lama ke dalamnya
            $lembarDefault = DB::table('lembar_perhitungans')->orderBy('id', 'asc')->first();

            if (!$lembarDefault) {
                $defaultId = DB::table('lembar_perhitungans')->insertGetId([
                    'nama_lembar' => 'Kejuruan Bisnis & Manajemen',
                    'periode'     => 'Angkatan I - 2026',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            } else {
                $defaultId = $lembarDefault->id;
            }

            DB::table($tabelPeserta)
                ->whereNull('lembar_perhitungan_id')
                ->update(['lembar_perhitungan_id' => $defaultId]);
        }
    }

    public function down(): void
    {
        $tabelPeserta = Schema::hasTable('pesertas')
            ? 'pesertas'
            : (Schema::hasTable('peserta') ? 'peserta' : null);

        if ($tabelPeserta && Schema::hasColumn($tabelPeserta, 'lembar_perhitungan_id')) {
            Schema::table($tabelPeserta, function (Blueprint $table) {
                $table->dropColumn('lembar_perhitungan_id');
            });
        }

        Schema::dropIfExists('lembar_perhitungans');
    }
};