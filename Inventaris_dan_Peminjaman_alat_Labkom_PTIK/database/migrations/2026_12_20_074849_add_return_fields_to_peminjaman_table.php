<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->timestamp('tanggal_dikembalikan')->nullable()->after('status');
            $table->foreignId('diterima_oleh')
                ->nullable()
                ->after('tanggal_dikembalikan')
                ->constrained('users')
                ->nullOnDelete();
            $table->text('catatan_pengembalian')->nullable()->after('diterima_oleh');
        });

        // OPSIONAL: aktifkan blok ini HANYA jika Anda wajib memakai nilai status 'selesai'
        // di database MySQL/MariaDB. Jika cukup 'dikembalikan', hapus blok ini.
        // DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan', 'selesai') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diterima_oleh');
            $table->dropColumn(['tanggal_dikembalikan', 'catatan_pengembalian']);
        });

        // OPSIONAL: sesuaikan jika blok ALTER TABLE di up() diaktifkan
        // DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'pending'");
    }
};
