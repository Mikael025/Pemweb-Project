<?php

namespace App\Http\Controllers;

use App\Models\SuratBebasLab;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SuratBebasLabController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:surat_bebas_lab.view', only: ['index', 'cetak']),
            new Middleware('permission:surat_bebas_lab.create', only: ['create', 'store']),
            new Middleware('role:admin|teknisi', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = SuratBebasLab::with(['penerbit'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $surats = $query->paginate(10)->withQueryString();

        return view('surat_bebas_lab.index', compact('surats', 'search'));
    }

    public function create(): View
    {
        return view('surat_bebas_lab.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:255'],
            'nim'     => ['required', 'string', 'max:50'],
            'alamat'  => ['required', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $surat = DB::transaction(function () use ($validated) {
            $tahun = date('Y');
            $romawiBulan = $this->getRomawiBulan(date('n'));
            
            $countThisYear = SuratBebasLab::whereYear('tanggal_terbit', $tahun)->count() + 1;
            $formattedNumber = sprintf('BL-11/LABKOM-PTIK/%s/%d/%04d', $romawiBulan, $tahun, $countThisYear);

            return SuratBebasLab::create([
                'nomor_surat'      => $formattedNumber,
                'nama'             => $validated['nama'],
                'nim'              => $validated['nim'],
                'alamat'           => $validated['alamat'],
                'diterbitkan_oleh' => Auth::id(),
                'tanggal_terbit'   => now()->toDateString(),
                'catatan'          => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('surat-bebas-lab.cetak', $surat)
            ->with('success', 'Surat Bebas Lab (BL-11) berhasil dibuat. Silakan periksa preview surat di bawah.');
    }

    public function cetak(SuratBebasLab $suratBebasLab): View
    {
        $suratBebasLab->load(['penerbit']);
        return view('surat_bebas_lab.cetak', compact('suratBebasLab'));
    }

    public function destroy(SuratBebasLab $suratBebasLab): RedirectResponse
    {
        $suratBebasLab->delete();

        return redirect()
            ->route('surat-bebas-lab.index')
            ->with('success', 'Data Surat Bebas Lab berhasil dihapus.');
    }

    private function getRomawiBulan(int $bulan): string
    {
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        return $romawi[$bulan] ?? 'I';
    }
}
