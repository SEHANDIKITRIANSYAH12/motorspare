@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('subtitle', 'Riwayat dan pencatatan barang masuk')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari sparepart..."
               class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-orange-500 focus:outline-none">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
    </form>
    <a href="{{ route('barang-masuk.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">
        + Catat Barang Masuk
    </a>
</div>

<div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-6 py-4">Tanggal</th>
                <th class="px-6 py-4">Sparepart</th>
                <th class="px-6 py-4">Jumlah</th>
                <th class="px-6 py-4">Oleh</th>
                <th class="px-6 py-4">Keterangan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($stockIns as $row)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 text-slate-600">{{ $row->tanggal->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <p class="font-medium text-slate-800">{{ $row->sparepart->nama }}</p>
                    <p class="text-xs text-slate-400">{{ $row->sparepart->kode }}</p>
                </td>
                <td class="px-6 py-4"><span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">+{{ $row->jumlah }}</span></td>
                <td class="px-6 py-4 text-slate-600">{{ $row->user->name }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $row->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada data barang masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($stockIns->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">{{ $stockIns->links() }}</div>
    @endif
</div>
@endsection
