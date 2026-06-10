@extends('layouts.app')

@section('title', 'Catat Barang Masuk')

@section('content')
<div class="mx-auto max-w-lg">
    <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
        <form method="POST" action="{{ route('barang-masuk.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                @error('tanggal')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Sparepart</label>
                <select name="sparepart_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="">Pilih Sparepart</option>
                    @foreach($spareparts as $sp)
                        <option value="{{ $sp->id }}" @selected(old('sparepart_id') == $sp->id)>{{ $sp->kode }} — {{ $sp->nama }} (Stok: {{ $sp->stok }})</option>
                    @endforeach
                </select>
                @error('sparepart_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah</label>
                <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                @error('jumlah')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Keterangan (opsional)</label>
                <textarea name="keterangan" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">{{ old('keterangan') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">Simpan</button>
                <a href="{{ route('barang-masuk.index') }}" class="rounded-xl border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
