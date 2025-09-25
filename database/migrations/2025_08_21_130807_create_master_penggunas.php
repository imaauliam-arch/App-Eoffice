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
        Schema::create('master_penggunas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengguna');
            $table->string('jabatan');
            $table->string('departemen');
            $table->enum('hak_akses', ['Admin', 'Pembuat', 'Pemeriksa', 'Penandatangan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_penggunas');
    }
};
