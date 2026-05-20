<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with(['karyawan', 'details.barang'])->orderByDesc('TglMasuk');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('TglMasuk', [$request->dari, $request->sampai]);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('IdStokMasuk', 'like', "%{$search}%")
                  ->orWhereHas('karyawan', fn($q) => $q->where('NamaKaryawan', 'like', "%{$search}%"));
        }

        $stokMasuks = $query->paginate(10)->withQueryString();
        return view('stok-masuk.index', compact('stokMasuks'));
    }

    public function create()
    {
        $karyawans = Karyawan::orderBy('NamaKaryawan')->get();
        $barangs = Barang::orderBy('NamaBarang')->get();
        $nextId = $this->generateId();
        return view('stok-masuk.create', compact('karyawans', 'barangs', 'nextId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'TglMasuk' => 'required|date',
            'NoKaryawan' => 'required|exists:tbKaryawan,NoKaryawan',
            'details' => 'required|array|min:1',
            'details.*.IdBarang' => 'required|exists:tbBarang,IdBarang',
            'details.*.Jumlah' => 'required|integer|min:1',
            'details.*.HargaSatuan' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $stokMasuk = BarangMasuk::create([
                'IdStokMasuk' => $this->generateId(),
                'TglMasuk' => $request->TglMasuk,
                'NoKaryawan' => $request->NoKaryawan,
                'Keterangan' => $request->Keterangan,
                'IdPengguna' => auth()->id(),
            ]);

            foreach ($request->details as $detail) {
                DetailBarangMasuk::create([
                    'IdStokMasuk' => $stokMasuk->IdStokMasuk,
                    'IdBarang' => $detail['IdBarang'],
                    'Jumlah' => $detail['Jumlah'],
                    'HargaSatuan' => $detail['HargaSatuan'],
                ]);
                Barang::where('IdBarang', $detail['IdBarang'])
                    ->increment('JumlahStok', $detail['Jumlah']);
            }
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Data stok masuk berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $stokMasuk = BarangMasuk::with(['details.barang', 'karyawan'])->findOrFail($id);
        $karyawans = Karyawan::orderBy('NamaKaryawan')->get();
        $barangs = Barang::orderBy('NamaBarang')->get();
        return view('stok-masuk.edit', compact('stokMasuk', 'karyawans', 'barangs'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'TglMasuk' => 'required|date',
            'NoKaryawan' => 'required|exists:tbKaryawan,NoKaryawan',
            'details' => 'required|array|min:1',
            'details.*.IdBarang' => 'required|exists:tbBarang,IdBarang',
            'details.*.Jumlah' => 'required|integer|min:1',
            'details.*.HargaSatuan' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $stokMasuk = BarangMasuk::with('details')->findOrFail($id);

            // Rollback stok lama
            foreach ($stokMasuk->details as $old) {
                Barang::where('IdBarang', $old->IdBarang)->decrement('JumlahStok', $old->Jumlah);
            }
            $stokMasuk->details()->delete();

            $stokMasuk->update([
                'TglMasuk' => $request->TglMasuk,
                'NoKaryawan' => $request->NoKaryawan,
                'Keterangan' => $request->Keterangan,
            ]);

            foreach ($request->details as $detail) {
                DetailBarangMasuk::create([
                    'IdStokMasuk' => $stokMasuk->IdStokMasuk,
                    'IdBarang' => $detail['IdBarang'],
                    'Jumlah' => $detail['Jumlah'],
                    'HargaSatuan' => $detail['HargaSatuan'],
                ]);
                Barang::where('IdBarang', $detail['IdBarang'])
                    ->increment('JumlahStok', $detail['Jumlah']);
            }
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Data stok masuk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $stokMasuk = BarangMasuk::with('details')->findOrFail($id);
            foreach ($stokMasuk->details as $detail) {
                Barang::where('IdBarang', $detail->IdBarang)->decrement('JumlahStok', $detail->Jumlah);
            }
            $stokMasuk->delete();
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Data stok masuk berhasil dihapus.');
    }

    private function generateId(): string
    {
        $prefix = 'SM-' . Carbon::now()->format('Ymd');
        $last = BarangMasuk::where('IdStokMasuk', 'like', $prefix . '%')
            ->orderByDesc('IdStokMasuk')->first();
        $seq = $last ? (int) substr($last->IdStokMasuk, -3) + 1 : 1;
        return $prefix . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
