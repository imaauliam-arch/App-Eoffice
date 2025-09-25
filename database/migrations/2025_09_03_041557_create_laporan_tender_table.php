<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_tender', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tender_id');
            $table->string('nama_tender');
            $table->string('klien');
            $table->string('lokasi_tender');
            $table->string('jenis_tender');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->string('status_final');
            $table->json('dokumen_user')->nullable(); // simpan array file user
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_tender');
    }
};
