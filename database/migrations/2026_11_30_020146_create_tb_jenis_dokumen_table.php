<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_jenis_dokumen', function (Blueprint $table) {
            $table->increments('id_jenis_dokumen');
            $table->string('nama_dokumen', 100);
            $table->text('syarat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_jenis_dokumen');
    }
};