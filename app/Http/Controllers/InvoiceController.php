<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\BarangKeluar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['barangKeluar.karyawan', 'barangKeluar.details.barang', 'pengguna'])
            ->orderByDesc('TglInvoice');

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('StatusInvoice', $request->status);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('TglInvoice', [$request->dari, $request->sampai]);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('NoInvoice', 'like', "%{$search}%")
                  ->orWhere('NoFaktur', 'like', "%{$search}%")
                  ->orWhereHas('barangKeluar.karyawan', fn($q) => $q->where('NamaKaryawan', 'like', "%{$search}%"));
        }

        $invoices = $query->paginate(10)->withQueryString();
        $statusList = ['Semua', 'Draft', 'Diterbitkan', 'Disetujui', 'Ditolak'];
        return view('invoice.index', compact('invoices', 'statusList'));
    }

    public function show(string $id)
    {
        $invoice = Invoice::with([
            'barangKeluar.karyawan',
            'barangKeluar.details.barang',
            'pengguna'
        ])->findOrFail($id);
        return view('invoice.show', compact('invoice'));
    }

    public function edit(string $id)
    {
        $invoice = Invoice::with(['barangKeluar.karyawan', 'barangKeluar.details.barang'])->findOrFail($id);
        if ($invoice->StatusInvoice !== 'Draft') {
            return redirect()->route('invoice.show', $id)
                ->with('error', 'Hanya invoice berstatus Draft yang dapat diedit.');
        }
        return view('invoice.edit', compact('invoice'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['CatatanManager' => 'nullable|string|max:500']);
        $invoice = Invoice::findOrFail($id);
        if ($invoice->StatusInvoice !== 'Draft') {
            return redirect()->route('invoice.show', $id)->with('error', 'Invoice tidak dapat diedit.');
        }
        $invoice->update(['CatatanManager' => $request->CatatanManager]);
        return redirect()->route('invoice.show', $id)->with('success', 'Invoice berhasil diperbarui.');
    }

    public function terbitkan(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        if ($invoice->StatusInvoice !== 'Draft') {
            return back()->with('error', 'Hanya invoice Draft yang dapat diterbitkan.');
        }
        $invoice->update(['StatusInvoice' => 'Diterbitkan']);
        return redirect()->route('invoice.show', $id)
            ->with('success', 'Invoice berhasil diterbitkan.');
    }

    public function setujui(Request $request, string $id)
    {
        $request->validate(['CatatanManager' => 'nullable|string|max:500']);
        $invoice = Invoice::findOrFail($id);
        if ($invoice->StatusInvoice !== 'Diterbitkan') {
            return back()->with('error', 'Hanya invoice Diterbitkan yang dapat disetujui.');
        }
        $invoice->update([
            'StatusInvoice' => 'Disetujui',
            'CatatanManager' => $request->CatatanManager,
            'TglDisetujui' => now(),
        ]);
        return redirect()->route('invoice.show', $id)
            ->with('success', 'Invoice berhasil disetujui.');
    }

    public function tolak(Request $request, string $id)
    {
        $request->validate(['CatatanManager' => 'nullable|string|max:500']);
        $invoice = Invoice::findOrFail($id);
        if ($invoice->StatusInvoice !== 'Diterbitkan') {
            return back()->with('error', 'Hanya invoice Diterbitkan yang dapat ditolak.');
        }
        $invoice->update([
            'StatusInvoice' => 'Ditolak',
            'CatatanManager' => $request->CatatanManager,
        ]);
        return redirect()->route('invoice.show', $id)
            ->with('success', 'Invoice telah ditolak.');
    }

    public function downloadPdf(string $id)
    {
        $invoice = Invoice::with([
            'barangKeluar.karyawan',
            'barangKeluar.details.barang',
            'pengguna'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('invoice.pdf', compact('invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Invoice-{$invoice->NoInvoice}.pdf");
    }
}
