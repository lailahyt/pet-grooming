<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama_kucing');
            $table->string('owner');
            $table->string('ras');
            $table->foreignId('layanan_id')->constrained('layanan');
            $table->date('tanggal')->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('no_wa', 20);
            $table->string('instagram')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->default('terkonfirmasi'); // terkonfirmasi | selesai | dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
