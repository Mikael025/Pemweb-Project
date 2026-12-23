<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            // 1. Perluas ENUM sementara agar menerima nilai lama dan baru
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan', 'sedang_dipinjam', 'sudah_balik') NOT NULL DEFAULT 'sedang_dipinjam'");
        }

        // 2. Ubah data lama ke nilai baru
        DB::table('peminjaman')
            ->whereIn('status', ['pending', 'disetujui'])
            ->update(['status' => 'sedang_dipinjam']);

        DB::table('peminjaman')
            ->whereIn('status', ['ditolak', 'dikembalikan'])
            ->update(['status' => 'sudah_balik']);

        if (DB::getDriverName() !== 'sqlite') {
            // 3. Persempit ENUM menjadi 2 status saja
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('sedang_dipinjam', 'sudah_balik', 'sebagian_dikembalikan') NOT NULL DEFAULT 'sedang_dipinjam'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan', 'sedang_dipinjam', 'sudah_balik') NOT NULL DEFAULT 'pending'");
        }

        DB::table('peminjaman')
            ->where('status', 'sedang_dipinjam')
            ->update(['status' => 'pending']);

        DB::table('peminjaman')
            ->where('status', 'sudah_balik')
            ->update(['status' => 'dikembalikan']);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'disetujui', 'ditolak', 'dikembalikan', 'sebagian_dikembalikan') NOT NULL DEFAULT 'pending'");
        }
    }
};
