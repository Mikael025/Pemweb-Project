<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class KategoriController extends Controller implements HasMiddleware
{
    /**
     * Mendaftarkan middleware permission untuk setiap aksi controller kategori.
     *
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:kategori.view', only: ['index']),
            new Middleware('permission:kategori.create', only: ['create', 'store']),
            new Middleware('permission:kategori.edit', only: ['edit', 'update']),
            new Middleware('permission:kategori.delete', only: ['destroy']),
        ];
    }

    /**
     * Menampilkan daftar kategori alat dengan paginasi.
     */
    public function index(): View
    {
        $kategoris = kategori::latest()->paginate(10);

        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menampilkan formulir tambah kategori baru.
     */
    public function create(): View
    {
        return view('kategori.create');
    }

    /**
     * Menyimpan data kategori baru yang sudah lolos validasi Form Request.
     */
    public function store(StoreKategoriRequest $request): RedirectResponse
    {
        kategori::create($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir ubah data kategori.
     */
    public function edit(kategori $kategori): View
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Memperbarui data kategori yang sudah lolos validasi Form Request.
     */
    public function update(UpdateKategoriRequest $request, kategori $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori dari basis data.
     */
    public function destroy(kategori $kategori): RedirectResponse
    {
        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
