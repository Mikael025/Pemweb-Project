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
        Schema::create('peminjaman_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->foreignId('peminjaman_detail_id')->constrained('peminjaman_details')->cascadeOnDelete();
            $table->foreignId('inventaris_id')->constrained('inventaris')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_dikembalikan');
            $table->string('kondisi_terima')->default('baik');
            $table->text('catatan')->nullable();
            $table->foreignId('diterima_oleh')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_returns');
    }
};
