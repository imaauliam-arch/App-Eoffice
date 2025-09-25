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
        Schema::create('dokumen_tender_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tender_id');   // relasi ke master_tender
            $table->unsignedBigInteger('dokumen_id');  // relasi ke master_dokumen_tender
            $table->string('file_path')->nullable();   // lokasi file user
            $table->enum('status', ['belum','terkumpul'])->default('belum');
            $table->timestamps();

               $table->foreign('tender_id')->references('id')->on('master_tender')->onDelete('cascade');
    $table->foreign('dokumen_id')->references('id')->on('master_dokumen_tender')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_tender_user');
    }
};
