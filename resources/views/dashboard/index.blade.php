@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan inventory sparepart motor hari ini')

@section('content-bg')
    <img src="{{ asset('images/motor-bg-art.png') }}"
         alt=""
         aria-hidden="true"
         class="absolute left-1/2 top-[58%] h-auto w-[900px] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-[0.07]">
@endsection

@section('content')
<div class="relative">
<div class="relative z-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Sparepart</p>
                <p class="mt-2 text-3xl font-bold text-slate-800">{{ number_format($totalSparepart) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Stok</p>
                <p class="mt-2 text-3xl font-bold text-slate-800">{{ number_format($totalStok) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Barang Masuk Hari Ini</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ number_format($barangMasukHariIni) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Barang Keluar Hari Ini</p>
                <p class="mt-2 text-3xl font-bold text-red-600">{{ number_format($barangKeluarHariIni) }}</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-red-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="relative z-10 mt-8 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Stok Rendah (≤ 5)</h2>
            <a href="{{ route('spareparts.index') }}" class="text-sm text-orange-500 hover:underline">Lihat semua</a>
        </div>
        @if($stokRendah->isEmpty())
            <p class="text-sm text-slate-400">Semua stok dalam kondisi aman.</p>
        @else
            <div class="space-y-3">
                @foreach($stokRendah as $item)
                <div class="flex items-center justify-between rounded-lg bg-red-50 px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-slate-800">{{ $item->nama }}</p>
                        <p class="text-xs text-slate-500">{{ $item->kode }} · {{ $item->category->nama }}</p>
                    </div>
                    <span class="rounded-full bg-red-500 px-2.5 py-0.5 text-xs font-bold text-white">{{ $item->stok }}</span>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
        <h2 class="mb-4 font-semibold text-slate-800">Aksi Cepat</h2>
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('spareparts.create') }}" class="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 p-4 text-center transition hover:border-orange-300 hover:bg-orange-50">
                <svg class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="text-sm font-medium text-slate-700">Tambah Sparepart</span>
            </a>
            <a href="{{ route('barang-masuk.create') }}" class="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 p-4 text-center transition hover:border-emerald-300 hover:bg-emerald-50">
                <svg class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                <span class="text-sm font-medium text-slate-700">Barang Masuk</span>
            </a>
            <a href="{{ route('barang-keluar.create') }}" class="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 p-4 text-center transition hover:border-red-300 hover:bg-red-50">
                <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                <span class="text-sm font-medium text-slate-700">Barang Keluar</span>
            </a>
            <a href="{{ route('laporan.pdf.stok') }}" class="flex flex-col items-center gap-2 rounded-xl border-2 border-dashed border-slate-200 p-4 text-center transition hover:border-blue-300 hover:bg-blue-50">
                <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="text-sm font-medium text-slate-700">Cetak PDF</span>
            </a>
        </div>
    </div>
</div>

{{-- Ilustrasi motor --}}
<div class="pointer-events-none absolute inset-x-0 top-[52%] z-0 flex -translate-y-1/2 justify-center">
    <img src="{{ asset('images/motor-bg-art.png') }}"
         alt=""
         aria-hidden="true"
         class="max-h-80 w-full max-w-4xl object-contain opacity-25">
</div>
</div>
@endsection
