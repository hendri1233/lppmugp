<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permohonan', 30)->unique();
            $table->foreignId('id_user')->constrained('users')->restrictOnDelete();
            $table->enum('jenis_kegiatan', ['Penelitian', 'Pengabdian']);
            $table->text('judul_kegiatan');
            $table->string('lokasi', 255);
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->text('tujuan')->nullable();
            // Boleh kosong hanya untuk draf; wajib saat dikirim (divalidasi aplikasi)
            $table->string('file_proposal', 255)->nullable();
            $table->string('nama_file_asli', 255)->nullable();
            $table->enum('status', ['draft', 'diajukan', 'revisi', 'diverifikasi', 'disetujui', 'ditolak'])->default('diajukan');
            $table->text('catatan_revisi')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('id_verifikator')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('id_penyetuju')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('diajukan_at')->nullable();
            $table->dateTime('diverifikasi_at')->nullable();
            $table->dateTime('diputuskan_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('created_at');
            $table->index('jenis_kegiatan');
        });

        Schema::create('surat_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_permohonan')->unique()->constrained('permohonan')->restrictOnDelete();
            $table->string('nomor_surat', 60)->unique();
            $table->unsignedInteger('nomor_urut');
            $table->year('tahun');
            $table->date('tanggal_terbit');
            $table->string('kode_verifikasi', 40)->unique();
            $table->string('file_surat', 255);
            $table->foreignId('diterbitkan_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('tanggal_terbit');
            $table->index(['tahun', 'nomor_urut']);
        });

        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_permohonan')->constrained('permohonan')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_lama', 20)->nullable();
            $table->string('status_baru', 20);
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // Versi berkas proposal (file lama tetap disimpan saat unggah ulang)
        Schema::create('riwayat_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_permohonan')->constrained('permohonan')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_path', 255);
            $table->string('nama_file_asli', 255);
            $table->unsignedInteger('ukuran')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_berkas');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('surat_tugas');
        Schema::dropIfExists('permohonan');
    }
};
