<?php

namespace App\Http\Controllers;

use App\Models\inventaris;
use App\Models\kategori;
use App\Models\lokasi;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $query = inventaris::with(['category', 'location']);

        // Fitur pencarian & filter opsional berdasarkan kategori/lokasi
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        $inventaris = $query->latest()->paginate(10)->withQueryString();
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.index', compact('inventaris', 'kategoris', 'lokasis'));
    }

    public function create()
    {
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.create', compact('kategoris', 'lokasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'       => 'required|exists:kategoris,id', // sesuaikan nama tabel jika bukan 'kategoris'
            'location_id'       => 'required|exists:lokasis,id',   // sesuaikan nama tabel jika bukan 'lokasis'
            'code'              => 'nullable|string|max:100|unique:inventaris,code',
            'name'              => 'required|string|max:255',
            'brand_model'       => 'nullable|string|max:255',
            'purchase_year'     => 'nullable|integer|digits:4|min:1990|max:' . date('Y'),
            'qty_baik'          => 'required|integer|min:0',
            'qty_kurang_baik'   => 'required|integer|min:0',
            'qty_rusak'         => 'required|integer|min:0',
            'specific_location' => 'nullable|string|max:255',
            'notes'             => 'nullable|string',
        ]);

        // Cegah input barang dengan total jumlah 0
        if (($validated['qty_baik'] + $validated['qty_kurang_baik'] + $validated['qty_rusak']) < 1) {
            return back()
                ->withErrors(['qty_baik' => 'Minimal harus ada 1 barang (Baik, Kurang Baik, atau Rusak).'])
                ->withInput();
        }

        inventaris::create($validated);

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show(inventaris $inventari)
    {
        $inventari->load(['category', 'location']);
        return view('inventaris.show', compact('inventari'));
    }

    public function edit(inventaris $inventari)
    {
        $kategoris = kategori::all();
        $lokasis = lokasi::all();

        return view('inventaris.edit', compact('inventari', 'kategoris', 'lokasis'));
    }

    public function update(Request $request, inventaris $inventari)
    {
        $validated = $request->validate([
            'category_id'       => 'required|exists:kategoris,id',
            'location_id'       => 'required|exists:lokasis,id',
            'code'              => 'nullable|string|max:100|unique:inventaris,code,' . $inventari->id,
            'name'              => 'required|string|max:255',
            'brand_model'       => 'nullable|string|max:255',
            'purchase_year'     => 'nullable|integer|digits:4|min:1990|max:' . date('Y'),
            'qty_baik'          => 'required|integer|min:0',
            'qty_kurang_baik'   => 'required|integer|min:0',
            'qty_rusak'         => 'required|integer|min:0',
            'specific_location' => 'nullable|string|max:255',
            'notes'             => 'nullable|string',
        ]);

        if (($validated['qty_baik'] + $validated['qty_kurang_baik'] + $validated['qty_rusak']) < 1) {
            return back()
                ->withErrors(['qty_baik' => 'Minimal harus ada 1 barang (Baik, Kurang Baik, atau Rusak).'])
                ->withInput();
        }

        $inventari->update($validated);

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(inventaris $inventari)
    {
        $inventari->delete();

        return redirect()->route('inventaris.index')->with('success', 'Data inventaris berhasil dihapus.');
    }
}
