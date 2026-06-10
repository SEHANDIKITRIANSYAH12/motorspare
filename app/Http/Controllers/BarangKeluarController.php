<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = StockOut::with(['sparepart', 'user']);

        if ($search = $request->get('search')) {
            $query->whereHas('sparepart', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        return view('barang-keluar.index', [
            'stockOuts' => $query->latest('tanggal')->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('barang-keluar.create', [
            'spareparts' => Sparepart::where('stok', '>', 0)->orderBy('nama')->get(),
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

        $sparepart = Sparepart::findOrFail($data['sparepart_id']);

        if ($sparepart->stok < $data['jumlah']) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok tidak mencukupi. Stok tersedia: {$sparepart->stok}",
            ]);
        }

        DB::transaction(function () use ($data, $request, $sparepart) {
            StockOut::create([
                ...$data,
                'user_id' => $request->user()->id,
            ]);

            $sparepart->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil dicatat.');
    }
}
