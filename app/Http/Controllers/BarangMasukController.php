<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = StockIn::with(['sparepart', 'user']);

        if ($search = $request->get('search')) {
            $query->whereHas('sparepart', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        return view('barang-masuk.index', [
            'stockIns' => $query->latest('tanggal')->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('barang-masuk.create', [
            'spareparts' => Sparepart::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $request) {
            StockIn::create([
                ...$data,
                'user_id' => $request->user()->id,
            ]);

            Sparepart::where('id', $data['sparepart_id'])
                ->increment('stok', $data['jumlah']);
        });

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }
}
