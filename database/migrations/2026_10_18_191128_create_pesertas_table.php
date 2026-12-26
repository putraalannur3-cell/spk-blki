<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesertas', function (Blueprint $table) {
            $table->id();

            $table->string('no_registrasi')->unique(); // Contoh: BSM-2026-001
            $table->string('nama');

            // Menggunakan tipe decimal untuk nilai yang memiliki koma/pecahan
            $table->decimal('c1_presensi', 5, 2)->default(0);
            $table->decimal('c2_disiplin', 5, 2)->default(0);
            $table->decimal('c3_prakarsa', 5, 2)->default(0);
            $table->decimal('c4_kerja_sama', 5, 2)->default(0);

            $table->decimal('c5_teori', 5, 2)->default(0);
            $table->decimal('c6_praktek', 5, 2)->default(0);

            $table->decimal('skor_akhir', 8, 4)->default(0); // Dibuat lebih detail (4 angka di belakang koma)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesertas');
    }
};
