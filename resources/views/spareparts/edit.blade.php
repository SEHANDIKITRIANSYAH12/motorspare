@extends('layouts.app')

@section('title', 'Edit Sparepart')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
        <form method="POST" action="{{ route('spareparts.update', $sparepart) }}" class="space-y-6">
            @csrf @method('PUT')
            @include('spareparts._form')
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-orange-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Perbarui</button>
                <a href="{{ route('spareparts.index') }}" class="rounded-xl border border-slate-300 px-6 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
