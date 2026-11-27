<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('tautan', 255)->nullable();
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['id_user', 'dibaca_at']);
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 60);
            $table->text('keterangan')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('aksi');
        });

        // Jawaban kuesioner System Usability Scale (SUS)
        Schema::create('sus_responden', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_responden', 100);
            $table->enum('peran', ['dosen', 'admin', 'pimpinan']);
            $table->json('jawaban'); // 10 angka skala 1-5
            $table->decimal('skor', 5, 2);
            $table->text('saran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sus_responden');
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('notifikasi');
    }
};
