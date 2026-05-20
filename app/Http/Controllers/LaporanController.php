<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function stokMasuk(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? Carbon::now()->toDateString();

        $data = BarangMasuk::with(['karyawan', 'details.barang'])
            ->whereBetween('TglMasuk', [$dari, $sampai])
            ->orderBy('TglMasuk')
            ->get();

        return view('laporan.stok-masuk', compact('data', 'dari', 'sampai'));
    }

    public function stokKeluar(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? Carbon::now()->toDateString();

        $data = BarangKeluar::with(['karyawan', 'details.barang'])
            ->whereBetween('TglKeluar', [$dari, $sampai])
            ->orderBy('TglKeluar')
            ->get();

        return view('laporan.stok-keluar', compact('data', 'dari', 'sampai'));
    }

    public function rekapBulanan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('Y-m');
        $dari = Carbon::parse($bulan . '-01')->startOfMonth();
        $sampai = $dari->copy()->endOfMonth();

        $barangs = Barang::with(['stokMinimum'])->get()->map(function ($b) use ($dari, $sampai) {
            $masuk = $b->detailMasuk()
                ->whereHas('barangMasuk', fn($q) => $q->whereBetween('TglMasuk', [$dari, $sampai]))
                ->sum('Jumlah');
            $keluar = $b->detailKeluar()
                ->whereHas('barangKeluar', fn($q) => $q->whereBetween('TglKeluar', [$dari, $sampai]))
                ->sum('Jumlah');
            return [
                'IdBarang' => $b->IdBarang,
                'NamaBarang' => $b->NamaBarang,
                'Satuan' => $b->Satuan,
                'StokAwal' => $b->JumlahStok - $masuk + $keluar,
                'Masuk' => $masuk,
                'Keluar' => $keluar,
                'StokAkhir' => $b->JumlahStok,
            ];
        });

        return view('laporan.rekap-bulanan', compact('barangs', 'bulan', 'dari', 'sampai'));
    }

    public function stokMasukPdf(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? Carbon::now()->toDateString();

        $data = BarangMasuk::with(['karyawan', 'details.barang'])
            ->whereBetween('TglMasuk', [$dari, $sampai])
            ->orderBy('TglMasuk')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.stok-masuk', compact('data', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Stok-Masuk-{$dari}-sd-{$sampai}.pdf");
    }

    public function stokKeluarPdf(Request $request)
    {
        $dari = $request->dari ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? Carbon::now()->toDateString();

        $data = BarangKeluar::with(['karyawan', 'details.barang'])
            ->whereBetween('TglKeluar', [$dari, $sampai])
            ->orderBy('TglKeluar')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.stok-keluar', compact('data', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Stok-Keluar-{$dari}-sd-{$sampai}.pdf");
    }

    public function rekapPdf(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('Y-m');
        $dari = Carbon::parse($bulan . '-01')->startOfMonth();
        $sampai = $dari->copy()->endOfMonth();

        $barangs = Barang::with(['stokMinimum'])->get()->map(function ($b) use ($dari, $sampai) {
            $masuk = $b->detailMasuk()
                ->whereHas('barangMasuk', fn($q) => $q->whereBetween('TglMasuk', [$dari, $sampai]))
                ->sum('Jumlah');
            $keluar = $b->detailKeluar()
                ->whereHas('barangKeluar', fn($q) => $q->whereBetween('TglKeluar', [$dari, $sampai]))
                ->sum('Jumlah');
            return [
                'IdBarang' => $b->IdBarang,
                'NamaBarang' => $b->NamaBarang,
                'Satuan' => $b->Satuan,
                'StokAwal' => $b->JumlahStok - $masuk + $keluar,
                'Masuk' => $masuk,
                'Keluar' => $keluar,
                'StokAkhir' => $b->JumlahStok,
            ];
        });

        $pdf = Pdf::loadView('laporan.pdf.rekap-bulanan', compact('barangs', 'bulan', 'dari', 'sampai'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Rekap-Bulanan-{$bulan}.pdf");
    }
}
