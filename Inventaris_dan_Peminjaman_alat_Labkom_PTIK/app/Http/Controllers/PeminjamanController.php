<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\inventaris;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PeminjamanController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:peminjaman.view', only: ['index']),
            new Middleware('permission:peminjaman.create', only: ['create', 'store']),
        ];
    }

    public function index(): View
    {
        $query = Peminjaman::with(['user', 'inventaris'])->latest();

        // Jika bukan admin/teknisi, hanya tampilkan riwayat peminjaman miliknya sendiri
        if (! Auth::user()->hasAnyRole(['admin', 'teknisi'])) {
            $query->where('user_id', Auth::id());
        }

        $peminjamans = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create(): View
    {
        $inventaris = inventaris::where('qty_baik', '>', 0)->get();

        return view('peminjaman.create', compact('inventaris'));
    }

    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        Peminjaman::create([
            'user_id'         => Auth::id(),
            'inventaris_id'   => $request->inventaris_id,
            'jumlah'          => $request->jumlah,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keperluan'       => $request->keperluan,
            'status'          => 'pending',
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman alat berhasil dikirim.');
    }
}
