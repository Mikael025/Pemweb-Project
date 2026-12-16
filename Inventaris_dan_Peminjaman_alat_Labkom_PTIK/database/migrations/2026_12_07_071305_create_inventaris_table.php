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
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('kategori')->cascadeOnDelete(); // BL-02
            $table->foreignId('location_id')->constrained('lokasi')->cascadeOnDelete(); // BL-03 (Ruangan/Gedung)

            $table->string('code')->nullable()->unique(); // No. Kode Barang (opsional/auto)
            $table->string('name');                       // Nama Barang
            $table->string('brand_model')->nullable();    // Merk/Model
            $table->year('purchase_year')->nullable();    // Tahun Pembuatan/Pembelian

            // Rincian Kondisi (menggantikan quantity + enum condition)
            $table->unsignedInteger('qty_baik')->default(0);
            $table->unsignedInteger('qty_kurang_baik')->default(0);
            $table->unsignedInteger('qty_rusak')->default(0);

            // Total otomatis di level database (MySQL/MariaDB)
            $table->unsignedInteger('total_quantity')->storedAs('qty_baik + qty_kurang_baik + qty_rusak');

            $table->string('specific_location')->nullable(); // Misal: Lemari, Rak pertama
            $table->text('notes')->nullable();               // Keterangan (misal: white board)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
