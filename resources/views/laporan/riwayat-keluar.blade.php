@extends('layouts.app')

@section('title', 'Laporan — Riwayat Barang Keluar')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <span class="text-slate-400">s/d</span>
        <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
    </form>
    <a href="{{ route('laporan.pdf.keluar', request()->only(['from', 'to'])) }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
        Cetak PDF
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
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($stockOuts as $row)
            <tr class="hover:bg-slate-50">
                <td class="px-6 py-4">{{ $row->tanggal->format('d/m/Y') }}</td>
                <td class="px-6 py-4">{{ $row->sparepart->kode }} — {{ $row->sparepart->nama }}</td>
                <td class="px-6 py-4 font-semibold text-red-600">-{{ $row->jumlah }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $row->user->name }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($stockOuts->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">{{ $stockOuts->links() }}</div>
    @endif
</div>
@endsection
