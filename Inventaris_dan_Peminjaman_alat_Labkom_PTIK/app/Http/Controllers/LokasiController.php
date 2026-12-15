<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLokasiRequest;
use App\Http\Requests\UpdateLokasiRequest;
use App\Models\lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class LokasiController extends Controller implements HasMiddleware
{
    /**
     * Mendaftarkan middleware permission untuk setiap aksi controller lokasi.
     *
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:lokasi.view', only: ['index']),
            new Middleware('permission:lokasi.create', only: ['create', 'store']),
            new Middleware('permission:lokasi.edit', only: ['edit', 'update']),
            new Middleware('permission:lokasi.delete', only: ['destroy']),
        ];
    }

    /**
     * Menampilkan daftar lokasi laboratorium dengan paginasi.
     */
    public function index(): View
    {
        $lokasis = lokasi::latest()->paginate(10);

        return view('lokasi.index', compact('lokasis'));
    }

    /**
     * Menampilkan formulir tambah lokasi baru.
     */
    public function create(): View
    {
        return view('lokasi.create');
    }

    /**
     * Menyimpan data lokasi baru yang sudah lolos validasi Form Request.
     */
    public function store(StoreLokasiRequest $request): RedirectResponse
    {
        lokasi::create($request->validated());

        return redirect()
            ->route('lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data lokasi.
     */
    public function edit(lokasi $lokasi): View
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    /**
     * Memperbarui data lokasi yang sudah lolos validasi Form Request.
     */
    public function update(UpdateLokasiRequest $request, lokasi $lokasi): RedirectResponse
    {
        $lokasi->update($request->validated());

        return redirect()
            ->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Menghapus data lokasi dari basis data.
     */
    public function destroy(lokasi $lokasi): RedirectResponse
    {
        $lokasi->delete();

        return redirect()
            ->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
