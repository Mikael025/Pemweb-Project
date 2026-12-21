<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventarisRequest;
use App\Http\Requests\UpdateInventarisRequest;
use App\Models\inventaris;
use App\Models\kategori;
use App\Models\lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InventarisController extends Controller implements HasMiddleware
{
    /**
     * Mendaftarkan middleware permission untuk setiap aksi controller inventaris.
     *
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:inventaris.view', only: ['index', 'show']),
            new Middleware('permission:inventaris.create', only: ['create', 'store']),
            new Middleware('permission:inventaris.edit', only: ['edit', 'update']),
            new Middleware('permission:inventaris.delete', only: ['destroy']),
        ];
    }

    /**
     * Menampilkan daftar inventaris beserta pencarian dan filter kategori/lokasi.
     */
    public function index(Request $request): View
    {
        $query = inventaris::with(['category', 'location']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->integer('location_id'));
        }

        $inventaris = $query->latest()->paginate(10)->withQueryString();
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.index', compact('inventaris', 'kategoris', 'lokasis'));
    }

    /**
     * Menampilkan formulir tambah data inventaris baru.
     */
    public function create(): View
    {
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.create', compact('kategoris', 'lokasis'));
    }

    /**
     * Menyimpan data inventaris baru yang sudah lolos validasi Form Request.
     */
    public function store(StoreInventarisRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $fotos = $request->file('fotos', []);
        $captions = $request->input('captions', []);

        unset($validated['fotos'], $validated['captions']);

        $inventaris = inventaris::create($validated);

        if (!empty($fotos)) {
            foreach ($fotos as $index => $foto) {
                if ($foto && $foto->isValid()) {
                    $path = $foto->store('inventaris', 'public');
                    $caption = $captions[$index] ?? null;

                    $inventaris->fotos()->create([
                        'file_path' => $path,
                        'caption' => $caption,
                    ]);
                }
            }
        }

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    /**
     * Menampilkan rincian satu data inventaris beserta kategori dan lokasinya.
     */
    public function show(inventaris $inventari): View
    {
        $inventari->load(['category', 'location', 'fotos']);

        return view('inventaris.show', compact('inventari'));
    }

    /**
     * Menampilkan formulir ubah data inventaris.
     */
    public function edit(inventaris $inventari): View
    {
        $inventari->load('fotos');
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.edit', compact('inventari', 'kategoris', 'lokasis'));
    }

    /**
     * Memperbarui data inventaris yang sudah lolos validasi Form Request.
     */
    public function update(UpdateInventarisRequest $request, inventaris $inventari): RedirectResponse
    {
        $validated = $request->validated();
        $fotos = $request->file('fotos', []);
        $captions = $request->input('captions', []);
        $deleteFotoIds = $request->input('delete_fotos', []);

        unset($validated['fotos'], $validated['captions'], $validated['delete_fotos']);

        $inventari->update($validated);

        if (!empty($deleteFotoIds)) {
            $fotosHapus = $inventari->fotos()->whereIn('id', $deleteFotoIds)->get();
            foreach ($fotosHapus as $fotoHapus) {
                if (Storage::disk('public')->exists($fotoHapus->file_path)) {
                    Storage::disk('public')->delete($fotoHapus->file_path);
                }
                $fotoHapus->delete();
            }
        }

        if (!empty($fotos)) {
            foreach ($fotos as $index => $foto) {
                if ($foto && $foto->isValid()) {
                    $path = $foto->store('inventaris', 'public');
                    $caption = $captions[$index] ?? null;

                    $inventari->fotos()->create([
                        'file_path' => $path,
                        'caption' => $caption,
                    ]);
                }
            }
        }

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    /**
     * Menghapus satu data inventaris dari basis data.
     */
    public function destroy(inventaris $inventari): RedirectResponse
    {
        $inventari->load('fotos');
        foreach ($inventari->fotos as $foto) {
            if (Storage::disk('public')->exists($foto->file_path)) {
                Storage::disk('public')->delete($foto->file_path);
            }
        }

        $inventari->delete();

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}
