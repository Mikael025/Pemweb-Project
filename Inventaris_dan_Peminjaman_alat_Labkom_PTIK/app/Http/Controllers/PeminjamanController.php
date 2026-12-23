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
            new Middleware('role:admin|teknisi|staff', only: ['formKembalikan', 'prosesKembalikan', 'kembalikan']),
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

        // Statistik ringkasan
        $sedangDipinjamCount = Peminjaman::where('status', 'sedang_dipinjam')->count();
        $sebagianCount = Peminjaman::where('status', 'sebagian_dikembalikan')->count();
        $selesaiCount = Peminjaman::where('status', 'sudah_balik')->count();

        return view('peminjaman.index', compact('peminjamans', 'sedangDipinjamCount', 'sebagianCount', 'selesaiCount'));
    }

    public function create(): View
    {
        $inventaris = inventaris::whereRaw('(qty_baik + qty_kurang_baik) > 0')->get()->map(function ($alat) {
            $totalLayak = $alat->qty_baik + $alat->qty_kurang_baik;
            $sedangDipinjam = PeminjamanDetail::whereHas('peminjaman', function ($q) {
                $q->whereIn('status', ['sedang_dipinjam', 'sebagian_dikembalikan']);
            })
                ->where('inventaris_id', $alat->id)
                ->sum(DB::raw('jumlah - jumlah_dikembalikan'));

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
                    'jumlah_dikembalikan' => 0,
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

    public function formKembalikan(Peminjaman $peminjaman): View
    {
        $peminjaman->load(['user', 'details.inventaris', 'returns.penerima', 'returns.inventaris']);
        return view('peminjaman.kembalikan', compact('peminjaman'));
    }

    public function prosesKembalikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        abort_unless(
            $user->hasAnyRole(['admin', 'teknisi', 'staff']),
            403,
            'Hanya admin atau staff yang dapat memproses pengembalian barang.'
        );

        $returnsInput = $request->input('returns', []);

        DB::transaction(function () use ($peminjaman, $returnsInput) {
            foreach ($returnsInput as $ret) {
                $jumlahKembali = (int) ($ret['jumlah_kembali'] ?? 0);
                if ($jumlahKembali <= 0) {
                    continue;
                }

                $detailId = $ret['detail_id'] ?? null;
                $detail = PeminjamanDetail::findOrFail($detailId);

                $sisa = $detail->jumlah - $detail->jumlah_dikembalikan;
                if ($jumlahKembali > $sisa) {
                    $jumlahKembali = $sisa;
                }

                // Update jumlah dikembalikan pada detail
                $detail->increment('jumlah_dikembalikan', $jumlahKembali);

                // Buat log pengembalian
                $peminjaman->returns()->create([
                    'peminjaman_detail_id' => $detail->id,
                    'inventaris_id' => $detail->inventaris_id,
                    'jumlah_dikembalikan' => $jumlahKembali,
                    'kondisi_terima' => $ret['kondisi_terima'] ?? 'baik',
                    'catatan' => $ret['catatan'] ?? null,
                    'diterima_oleh' => Auth::id(),
                ]);

                // Update stok inventaris sesuai kondisi terima
                $alat = inventaris::find($detail->inventaris_id);
                if ($alat) {
                    $kondisi = $ret['kondisi_terima'] ?? 'baik';
                    if ($kondisi === 'baik') {
                        $alat->increment('qty_baik', $jumlahKembali);
                    } elseif ($kondisi === 'kurang_baik') {
                        $alat->increment('qty_kurang_baik', $jumlahKembali);
                    } else {
                        $alat->increment('qty_rusak', $jumlahKembali);
                    }
                }
            }

            // Periksa apakah semua item sudah dikembalikan sepenuhnya
            $peminjaman->load('details');
            $semuaLunas = true;
            $adaSebagian = false;

            foreach ($peminjaman->details as $det) {
                if ($det->jumlah_dikembalikan < $det->jumlah) {
                    $semuaLunas = false;
                }
                if ($det->jumlah_dikembalikan > 0) {
                    $adaSebagian = true;
                }
            }

            if ($semuaLunas) {
                $peminjaman->update([
                    'status' => 'sudah_balik',
                    'tanggal_dikembalikan' => now(),
                    'diterima_oleh' => Auth::id(),
                ]);
            } elseif ($adaSebagian) {
                $peminjaman->update([
                    'status' => 'sebagian_dikembalikan',
                ]);
            }
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Proses pengembalian barang berhasil disimpan.');
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        return $this->prosesKembalikan($request, $peminjaman);
    }
}
