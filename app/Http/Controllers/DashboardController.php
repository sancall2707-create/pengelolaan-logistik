<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\DetailBarangKeluar;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();

        $totalBarang = Barang::count();
        $totalStok = Barang::sum('JumlahStok');

        $totalMasukBulanIni = DetailBarangMasuk::whereHas('barangMasuk', function ($q) use ($startOfMonth) {
            $q->where('TglMasuk', '>=', $startOfMonth);
        })->sum('Jumlah');

        $totalKeluarBulanIni = DetailBarangKeluar::whereHas('barangKeluar', function ($q) use ($startOfMonth) {
            $q->where('TglKeluar', '>=', $startOfMonth);
        })->sum('Jumlah');

        $stokKritis = Barang::with('stokMinimum')
            ->get()
            ->filter(fn($b) => $b->isKritis())
            ->values();

        $invoicePending = Invoice::where('StatusInvoice', 'Diterbitkan')->count();
        $invoiceDraft = Invoice::where('StatusInvoice', 'Draft')->count();
        $invoiceDisetujui = Invoice::where('StatusInvoice', 'Disetujui')->count();

        // Tren 30 hari terakhir untuk chart
        $tren = collect(range(29, 0))->map(function ($daysAgo) {
            $date = Carbon::now()->subDays($daysAgo)->toDateString();
            $masuk = DetailBarangMasuk::whereHas('barangMasuk', fn($q) => $q->whereDate('TglMasuk', $date))->sum('Jumlah');
            $keluar = DetailBarangKeluar::whereHas('barangKeluar', fn($q) => $q->whereDate('TglKeluar', $date))->sum('Jumlah');
            return ['date' => $date, 'masuk' => (int) $masuk, 'keluar' => (int) $keluar];
        });

        // Top 5 barang paling banyak digunakan (keluar)
        $top5Barang = DetailBarangKeluar::select('IdBarang', DB::raw('SUM(Jumlah) as total_keluar'))
            ->with('barang')
            ->groupBy('IdBarang')
            ->orderByDesc('total_keluar')
            ->limit(5)
            ->get();

        // Distribusi per karyawan
        $distribusiKaryawan = BarangKeluar::select('NoKaryawan', DB::raw('COUNT(*) as total'))
            ->with('karyawan')
            ->groupBy('NoKaryawan')
            ->orderByDesc('total')
            ->limit(7)
            ->get();

        return view('dashboard.index', compact(
            'totalBarang', 'totalStok', 'totalMasukBulanIni', 'totalKeluarBulanIni',
            'stokKritis', 'invoicePending', 'invoiceDraft', 'invoiceDisetujui',
            'tren', 'top5Barang', 'distribusiKaryawan'
        ));
    }
}
