<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_tiket_crm', function (Blueprint $table) {
            $table->string('id_tiket', 15)->primary();
            $table->unsignedBigInteger('id_orangtua');
            $table->unsignedInteger('id_kategori');
            $table->string('subjek_tiket', 100);
            $table->text('deskripsi');
            $table->string('status_tiket', 20)->default('Buka');
            $table->timestamps();

            $table->foreign('id_orangtua')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_kategori')->references('id_kategori')->on('tb_kategori_layanan')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_tiket_crm');
    }
};