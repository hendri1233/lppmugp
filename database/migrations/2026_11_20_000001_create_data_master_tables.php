<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('fakultas', 100);
            $table->timestamps();
        });

        Schema::create('tahun_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 20)->unique(); // contoh: 2026/2027
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('kunci', 60)->primary();
            $table->text('nilai')->nullable();
        });

        // Penghitung atomik untuk kode permohonan dan nomor surat (per tahun)
        Schema::create('penghitung', function (Blueprint $table) {
            $table->string('kunci', 40)->primary();
            $table->unsignedInteger('nilai')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghitung');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('tahun_akademik');
        Schema::dropIfExists('program_studi');
    }
};
