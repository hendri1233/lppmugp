<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Anggota tim permohonan: dosen terdaftar (id_user terisi) atau diketik manual
        Schema::create('anggota_permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_permohonan')->constrained('permohonan')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('nidn', 20)->nullable();
            $table->string('program_studi', 100)->nullable();
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->timestamps();

            $table->index(['id_user', 'id_permohonan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_permohonan');
    }
};
