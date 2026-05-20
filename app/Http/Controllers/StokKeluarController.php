<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\Invoice;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::with(['karyawan', 'details.barang', 'invoice'])->orderByDesc('TglKeluar');

        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('TglKeluar', [$request->dari, $request->sampai]);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('NoFaktur', 'like', "%{$search}%")
                  ->orWhereHas('karyawan', fn($q) => $q->where('NamaKaryawan', 'like', "%{$search}%"));
        }

        $stokKeluars = $query->paginate(10)->withQueryString();
        return view('stok-keluar.index', compact('stokKeluars'));
    }

    public function create()
    {
        $karyawans = Karyawan::orderBy('NamaKaryawan')->get();
        $barangs = Barang::where('JumlahStok', '>', 0)->orderBy('NamaBarang')->get();
        $nextFaktur = $this->generateFaktur();
        return view('stok-keluar.create', compact('karyawans', 'barangs', 'nextFaktur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'TglKeluar' => 'required|date',
            'NoKaryawan' => 'required|exists:tbKaryawan,NoKaryawan',
            'FileMemo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'details' => 'required|array|min:1',
            'details.*.IdBarang' => 'required|exists:tbBarang,IdBarang',
            'details.*.Jumlah' => 'required|integer|min:1',
            'details.*.HargaSatuan' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $fileMemo = null;
            if ($request->hasFile('FileMemo')) {
                $fileMemo = $request->file('FileMemo')->store('memo', 'public');
            }

            // Validate stok cukup
            foreach ($request->details as $detail) {
                $barang = Barang::findOrFail($detail['IdBarang']);
                if ($barang->JumlahStok < $detail['Jumlah']) {
                    throw new \Exception("Stok {$barang->NamaBarang} tidak mencukupi. Stok tersedia: {$barang->JumlahStok}");
                }
            }

            $noFaktur = $this->generateFaktur();
            $barangKeluar = BarangKeluar::create([
                'NoFaktur' => $noFaktur,
                'TglKeluar' => $request->TglKeluar,
                'NoKaryawan' => $request->NoKaryawan,
                'FileMemo' => $fileMemo,
                'Keterangan' => $request->Keterangan,
                'IdPengguna' => auth()->id(),
            ]);

            foreach ($request->details as $detail) {
                DetailBarangKeluar::create([
                    'NoFaktur' => $barangKeluar->NoFaktur,
                    'IdBarang' => $detail['IdBarang'],
                    'Jumlah' => $detail['Jumlah'],
                    'HargaSatuan' => $detail['HargaSatuan'],
                ]);
                Barang::where('IdBarang', $detail['IdBarang'])
                    ->decrement('JumlahStok', $detail['Jumlah']);
            }

            // Auto-generate draft invoice
            Invoice::create([
                'NoInvoice' => 'INV-' . str_replace('FK-', '', $noFaktur),
                'NoFaktur' => $noFaktur,
                'TglInvoice' => $request->TglKeluar,
                'StatusInvoice' => 'Draft',
                'IdPengguna' => auth()->id(),
            ]);
        });

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Data stok keluar berhasil disimpan. Invoice draft telah dibuat.');
    }

    public function edit(string $id)
    {
        $stokKeluar = BarangKeluar::with(['details.barang', 'karyawan'])->findOrFail($id);
        if ($stokKeluar->invoice && in_array($stokKeluar->invoice->StatusInvoice, ['Diterbitkan', 'Disetujui'])) {
            return redirect()->route('stok-keluar.index')
                ->with('error', 'Data tidak dapat diubah karena invoice sudah diterbitkan/disetujui.');
        }
        $karyawans = Karyawan::orderBy('NamaKaryawan')->get();
        $barangs = Barang::orderBy('NamaBarang')->get();
        return view('stok-keluar.edit', compact('stokKeluar', 'karyawans', 'barangs'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'TglKeluar' => 'required|date',
            'NoKaryawan' => 'required|exists:tbKaryawan,NoKaryawan',
            'FileMemo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'details' => 'required|array|min:1',
            'details.*.IdBarang' => 'required|exists:tbBarang,IdBarang',
            'details.*.Jumlah' => 'required|integer|min:1',
            'details.*.HargaSatuan' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $stokKeluar = BarangKeluar::with('details')->findOrFail($id);

            foreach ($stokKeluar->details as $old) {
                Barang::where('IdBarang', $old->IdBarang)->increment('JumlahStok', $old->Jumlah);
            }
            $stokKeluar->details()->delete();

            $fileMemo = $stokKeluar->FileMemo;
            if ($request->hasFile('FileMemo')) {
                if ($fileMemo) Storage::disk('public')->delete($fileMemo);
                $fileMemo = $request->file('FileMemo')->store('memo', 'public');
            }

            foreach ($request->details as $detail) {
                $barang = Barang::findOrFail($detail['IdBarang']);
                if ($barang->JumlahStok < $detail['Jumlah']) {
                    throw new \Exception("Stok {$barang->NamaBarang} tidak mencukupi.");
                }
            }

            $stokKeluar->update([
                'TglKeluar' => $request->TglKeluar,
                'NoKaryawan' => $request->NoKaryawan,
                'FileMemo' => $fileMemo,
                'Keterangan' => $request->Keterangan,
            ]);

            foreach ($request->details as $detail) {
                DetailBarangKeluar::create([
                    'NoFaktur' => $stokKeluar->NoFaktur,
                    'IdBarang' => $detail['IdBarang'],
                    'Jumlah' => $detail['Jumlah'],
                    'HargaSatuan' => $detail['HargaSatuan'],
                ]);
                Barang::where('IdBarang', $detail['IdBarang'])
                    ->decrement('JumlahStok', $detail['Jumlah']);
            }
        });

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Data stok keluar berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $stokKeluar = BarangKeluar::with(['details', 'invoice'])->findOrFail($id);

            if ($stokKeluar->invoice && in_array($stokKeluar->invoice->StatusInvoice, ['Diterbitkan', 'Disetujui'])) {
                throw new \Exception("Tidak dapat menghapus: invoice sudah diterbitkan/disetujui.");
            }

            foreach ($stokKeluar->details as $detail) {
                Barang::where('IdBarang', $detail->IdBarang)->increment('JumlahStok', $detail->Jumlah);
            }

            if ($stokKeluar->FileMemo) {
                Storage::disk('public')->delete($stokKeluar->FileMemo);
            }

            $stokKeluar->invoice?->delete();
            $stokKeluar->delete();
        });

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Data stok keluar berhasil dihapus.');
    }

    private function generateFaktur(): string
    {
        $prefix = 'FK-' . Carbon::now()->format('Ymd');
        $last = BarangKeluar::where('NoFaktur', 'like', $prefix . '%')
            ->orderByDesc('NoFaktur')->first();
        $seq = $last ? (int) substr($last->NoFaktur, -3) + 1 : 1;
        return $prefix . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
