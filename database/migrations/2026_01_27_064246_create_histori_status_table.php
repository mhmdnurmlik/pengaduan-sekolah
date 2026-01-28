<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('histori_status', function (Blueprint $table) {
            $table->id('id_histori');
            $table->foreignId('id_aspirasi')->constrained('aspirasi', 'id_aspirasi')->onDelete('cascade');
            $table->enum('status', ['pending', 'proses', 'selesai', 'ditolak']);
            $table->date('tanggal_update');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histori_status');
    }
};