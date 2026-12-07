<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_balasan_tiket', function (Blueprint $table) {
            $table->increments('id_balasan');
            $table->string('id_tiket', 15);
            $table->unsignedBigInteger('id_pengguna');
            $table->text('isi_balasan');
            $table->timestamps();

            $table->foreign('id_tiket')->references('id_tiket')->on('tb_tiket_crm')->onDelete('cascade');
            $table->foreign('id_pengguna')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_balasan_tiket');
    }
};