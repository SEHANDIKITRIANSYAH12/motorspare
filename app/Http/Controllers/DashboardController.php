<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        return view('dashboard.index', [
            'totalSparepart' => Sparepart::count(),
            'totalStok' => Sparepart::sum('stok'),
            'barangMasukHariIni' => StockIn::whereDate('tanggal', $today)->sum('jumlah'),
            'barangKeluarHariIni' => StockOut::whereDate('tanggal', $today)->sum('jumlah'),
            'stokRendah' => Sparepart::with(['category', 'supplier'])
                ->where('stok', '<=', 5)
                ->orderBy('stok')
                ->limit(5)
                ->get(),
            'transaksiTerbaru' => collect()
                ->merge(
                    StockIn::with('sparepart')->latest()->limit(5)->get()
                        ->map(fn ($item) => ['type' => 'masuk', 'item' => $item])
                )
                ->merge(
                    StockOut::with('sparepart')->latest()->limit(5)->get()
                        ->map(fn ($item) => ['type' => 'keluar', 'item' => $item])
                )
                ->sortByDesc(fn ($row) => $row['item']->created_at)
                ->take(8),
        ]);
    }
}
