<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengajuan_dokumen', function (Blueprint $table) {
            $table->string('id_pengajuan', 15)->primary();
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedInteger('id_jenis_dokumen');
            $table->text('keperluan');
            $table->string('file_syarat', 255);
            $table->string('file_hasil', 255)->nullable();
            $table->string('status_pengajuan', 20)->default('Menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->foreign('id_siswa')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_jenis_dokumen')->references('id_jenis_dokumen')->on('tb_jenis_dokumen')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengajuan_dokumen');
    }
};