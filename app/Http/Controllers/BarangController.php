<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokMinimum;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('stokMinimum');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('NamaBarang', 'like', "%{$search}%")
                  ->orWhere('IdBarang', 'like', "%{$search}%")
                  ->orWhere('Kategori', 'like', "%{$search}%");
        }
        if ($request->filled('kategori')) {
            $query->where('Kategori', $request->kategori);
        }
        $barangs = $query->paginate(15)->withQueryString();
        $kategoris = Barang::distinct()->pluck('Kategori')->filter()->sort()->values();
        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Barang::distinct()->pluck('Kategori')->filter()->sort()->values();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'IdBarang' => 'required|string|max:15|unique:tbBarang,IdBarang',
            'NamaBarang' => 'required|string|max:150',
            'Satuan' => 'required|string|max:30',
            'Kategori' => 'nullable|string|max:100',
            'JumlahStok' => 'required|integer|min:0',
            'HargaSatuan' => 'required|numeric|min:0',
            'StokMinimum' => 'required|integer|min:0',
        ], [
            'IdBarang.unique' => 'ID Barang sudah digunakan.',
        ]);

        $barang = Barang::create($request->only(['IdBarang', 'NamaBarang', 'Satuan', 'Kategori', 'JumlahStok', 'HargaSatuan']));

        StokMinimum::updateOrCreate(
            ['IdBarang' => $barang->IdBarang],
            ['StokMinimum' => $request->StokMinimum]
        );

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $barang = Barang::with('stokMinimum')->findOrFail($id);
        $kategoris = Barang::distinct()->pluck('Kategori')->filter()->sort()->values();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'NamaBarang' => 'required|string|max:150',
            'Satuan' => 'required|string|max:30',
            'Kategori' => 'nullable|string|max:100',
            'JumlahStok' => 'required|integer|min:0',
            'HargaSatuan' => 'required|numeric|min:0',
            'StokMinimum' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->only(['NamaBarang', 'Satuan', 'Kategori', 'JumlahStok', 'HargaSatuan']));

        StokMinimum::updateOrCreate(
            ['IdBarang' => $barang->IdBarang],
            ['StokMinimum' => $request->StokMinimum]
        );

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
