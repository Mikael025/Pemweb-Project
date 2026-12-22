<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_bebas_lab', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->string('nama');
            $table->string('nim');
            $table->text('alamat');
            $table->foreignId('diterbitkan_oleh')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_terbit');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_bebas_lab');
    }
};
