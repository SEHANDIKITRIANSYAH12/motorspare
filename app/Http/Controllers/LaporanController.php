<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\StockIn;
use App\Models\StockOut;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function stok(Request $request)
    {
        $query = Sparepart::with(['category', 'supplier']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        return view('laporan.stok', [
            'spareparts' => $query->orderBy('nama')->paginate(15)->withQueryString(),
        ]);
    }

    public function riwayatMasuk(Request $request)
    {
        $query = StockIn::with(['sparepart', 'user']);

        if ($from = $request->get('from')) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('tanggal', '<=', $to);
        }

        return view('laporan.riwayat-masuk', [
            'stockIns' => $query->latest('tanggal')->paginate(15)->withQueryString(),
        ]);
    }

    public function riwayatKeluar(Request $request)
    {
        $query = StockOut::with(['sparepart', 'user']);

        if ($from = $request->get('from')) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('tanggal', '<=', $to);
        }

        return view('laporan.riwayat-keluar', [
            'stockOuts' => $query->latest('tanggal')->paginate(15)->withQueryString(),
        ]);
    }

    public function pdfStok()
    {
        $spareparts = Sparepart::with(['category', 'supplier'])->orderBy('nama')->get();

        $pdf = Pdf::loadView('laporan.pdf.stok', compact('spareparts'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-'.now()->format('Y-m-d').'.pdf');
    }

    public function pdfMasuk(Request $request)
    {
        $query = StockIn::with(['sparepart', 'user']);

        if ($from = $request->get('from')) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('tanggal', '<=', $to);
        }

        $stockIns = $query->latest('tanggal')->get();

        $pdf = Pdf::loadView('laporan.pdf.masuk', compact('stockIns'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-barang-masuk-'.now()->format('Y-m-d').'.pdf');
    }

    public function pdfKeluar(Request $request)
    {
        $query = StockOut::with(['sparepart', 'user']);

        if ($from = $request->get('from')) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('tanggal', '<=', $to);
        }

        $stockOuts = $query->latest('tanggal')->get();

        $pdf = Pdf::loadView('laporan.pdf.keluar', compact('stockOuts'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-barang-keluar-'.now()->format('Y-m-d').'.pdf');
    }
}
