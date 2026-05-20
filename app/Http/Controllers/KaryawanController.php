<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('NamaKaryawan', 'like', "%{$search}%")
                  ->orWhere('NoKaryawan', 'like', "%{$search}%");
        }
        $karyawans = $query->paginate(10)->withQueryString();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'NoKaryawan' => 'required|string|max:15|unique:tbKaryawan,NoKaryawan',
            'NamaKaryawan' => 'required|string|max:100',
            'Jabatan' => 'required|string|max:100',
        ], [
            'NoKaryawan.unique' => 'No. Karyawan sudah terdaftar.',
        ]);

        Karyawan::create($request->only(['NoKaryawan', 'NamaKaryawan', 'Jabatan']));

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'NamaKaryawan' => 'required|string|max:100',
            'Jabatan' => 'required|string|max:100',
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($request->only(['NamaKaryawan', 'Jabatan']));

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}
