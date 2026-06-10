@extends('layouts.app')

@section('title', 'Laporan — Data Stok Saat Ini')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari sparepart..."
               class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-orange-500 focus:outline-none">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
    </form>
    <a href="{{ route('laporan.pdf.stok') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Cetak PDF
    </a>
</div>

<div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
            <tr>
                <th class="px-6 py-4">Kode</th>
                <th class="px-6 py-4">Nama</th>
                <th class="px-6 py-4">Kategori</th>
                <th class="px-6 py-4">Supplier</th>
                <th class="px-6 py-4">Harga</th>
                <th class="px-6 py-4">Stok</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($spareparts as $sp)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4 font-mono text-xs text-orange-600">{{ $sp->kode }}</td>
                <td class="px-6 py-4 font-medium">{{ $sp->nama }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $sp->category->nama }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $sp->supplier->nama }}</td>
                <td class="px-6 py-4">Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4 font-semibold {{ $sp->stok <= 5 ? 'text-red-600' : 'text-green-600' }}">{{ $sp->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($spareparts->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">{{ $spareparts->links() }}</div>
    @endif
</div>
@endsection
