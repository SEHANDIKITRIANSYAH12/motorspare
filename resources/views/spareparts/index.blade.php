@extends('layouts.app')

@section('title', 'Data Sparepart')
@section('subtitle', 'Kelola data sparepart motor')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama..."
               class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20">
        <select name="category_id" class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-orange-500 focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
    </form>
    <a href="{{ route('spareparts.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-orange-600">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Sparepart
    </a>
</div>

<div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Nama Sparepart</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Supplier</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Stok</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($spareparts as $sp)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-mono text-xs font-medium text-orange-600">{{ $sp->kode }}</td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $sp->nama }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $sp->category->nama }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $sp->supplier->nama }}</td>
                    <td class="px-6 py-4 text-slate-600">Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sp->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $sp->stok }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('spareparts.edit', $sp) }}" class="mr-2 text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('spareparts.destroy', $sp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus sparepart ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">Belum ada data sparepart.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($spareparts->hasPages())
        <div class="border-t border-slate-100 px-6 py-4">{{ $spareparts->links() }}</div>
    @endif
</div>
@endsection
