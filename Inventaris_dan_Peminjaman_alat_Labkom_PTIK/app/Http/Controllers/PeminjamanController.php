<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\inventaris;
use App\Models\Peminjaman;
use App\Models\User;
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
            new Middleware('role:admin|teknisi', only: ['kembalikan']),
        ];
    }

    public function index(): View
    {
        $query = Peminjaman::with(['user', 'inventaris'])->latest();

        /** @var User $user */
        $user = Auth::user();

        // Jika bukan admin/teknisi, hanya tampilkan riwayat peminjaman miliknya sendiri
        if (! $user->hasAnyRole(['admin', 'teknisi'])) {
            $query->where('user_id', Auth::id());
        }

        $peminjamans = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create(): View
    {
        $inventaris = inventaris::whereRaw('(qty_baik + qty_kurang_baik) > 0')->get()->map(function ($alat) {
            $totalLayak = $alat->qty_baik + $alat->qty_kurang_baik;
            $sedangDipinjam = Peminjaman::where('inventaris_id', $alat->id)
                ->where('status', 'sedang_dipinjam')
                ->sum('jumlah');

            $alat->total_layak = $totalLayak;
            $alat->sedang_dipinjam = $sedangDipinjam;
            $alat->sisa_tersedia = max(0, $totalLayak - $sedangDipinjam);

            return $alat;
        });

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
            'status'          => 'sedang_dipinjam',
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman alat berhasil. Status: Sedang Dipinjam.');
    }

    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        $peminjaman->update(['status' => 'sudah_balik']);

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Alat berhasil ditandai sudah balik.');
    }
}
