<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\inventaris;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeminjamanController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:peminjaman.view', only: ['index']),
            new Middleware('permission:peminjaman.create', only: ['create', 'store']),
            new Middleware('role:admin|teknisi|staff', only: ['kembalikan']),
        ];
    }

    public function index(): View
    {
        $query = Peminjaman::with(['user', 'inventaris', 'details.inventaris', 'penerima'])->latest();

        /** @var User $user */
        $user = Auth::user();

        // Jika bukan admin/teknisi/staff, hanya tampilkan riwayat peminjaman miliknya sendiri
        if (! $user->hasAnyRole(['admin', 'teknisi', 'staff'])) {
            $query->where('user_id', Auth::id());
        }

        $peminjamans = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create(): View
    {
        $inventaris = inventaris::whereRaw('(qty_baik + qty_kurang_baik) > 0')->get()->map(function ($alat) {
            $totalLayak = $alat->qty_baik + $alat->qty_kurang_baik;
            $sedangDipinjam = PeminjamanDetail::whereHas('peminjaman', function ($q) {
                $q->where('status', 'sedang_dipinjam');
            })
                ->where('inventaris_id', $alat->id)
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
        $items = $request->input('items', []);
        $firstItem = $items[0] ?? ['inventaris_id' => null, 'jumlah' => 1];

        $mengandungKurangBaik = false;

        DB::transaction(function () use ($request, $items, $firstItem, &$mengandungKurangBaik) {
            $peminjaman = Peminjaman::create([
                'user_id'         => Auth::id(),
                'inventaris_id'   => $firstItem['inventaris_id'],
                'jumlah'          => $firstItem['jumlah'],
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'keperluan'       => $request->keperluan,
                'status'          => 'sedang_dipinjam',
            ]);

            foreach ($items as $item) {
                $peminjaman->details()->create([
                    'inventaris_id' => $item['inventaris_id'],
                    'jumlah'        => $item['jumlah'],
                ]);

                $alat = inventaris::find($item['inventaris_id']);
                if ($alat && (int) $item['jumlah'] > $alat->qty_baik) {
                    $mengandungKurangBaik = true;
                }
            }
        });

        $response = redirect()
            ->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil diajukan.');

        if ($mengandungKurangBaik) {
            $response->with('warning', 'Perhatian: Terdapat alat dengan kondisi kurang baik yang ikut dipinjam dalam pengajuan ini.');
        }

        return $response;
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        abort_unless(
            $user->hasAnyRole(['admin', 'teknisi', 'staff']),
            403,
            'Hanya admin atau staff yang dapat memproses pengembalian barang.'
        );

        $statusSelesai = 'sudah_balik';

        if ($peminjaman->status === $statusSelesai) {
            return back()->with('error', 'Peminjaman ini sudah ditandai dikembalikan sebelumnya.');
        }

        if ($peminjaman->status !== 'sedang_dipinjam') {
            return back()->with('error', 'Hanya peminjaman yang sedang dipinjam yang dapat dikembalikan.');
        }

        $validated = $request->validate([
            'catatan_pengembalian' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($peminjaman, $statusSelesai, $validated) {
            $peminjaman->update([
                'status'               => $statusSelesai,
                'tanggal_dikembalikan' => now(),
                'diterima_oleh'        => Auth::id(),
                'catatan_pengembalian' => $validated['catatan_pengembalian'] ?? null,
            ]);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Pengembalian barang berhasil diproses.');
    }
}
