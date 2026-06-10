<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Kode Sparepart</label>
        <input type="text" name="kode" value="{{ old('kode', $sparepart->kode ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20"
               placeholder="SP-001">
        @error('kode')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama Sparepart</label>
        <input type="text" name="nama" value="{{ old('nama', $sparepart->nama ?? '') }}" required
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20">
        @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
        <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            <option value="">Pilih Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $sparepart->category_id ?? '') == $cat->id)>{{ $cat->nama }}</option>
            @endforeach
        </select>
        @error('category_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Supplier</label>
        <select name="supplier_id" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            <option value="">Pilih Supplier</option>
            @foreach($suppliers as $sup)
                <option value="{{ $sup->id }}" @selected(old('supplier_id', $sparepart->supplier_id ?? '') == $sup->id)>{{ $sup->nama }}</option>
            @endforeach
        </select>
        @error('supplier_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga', $sparepart->harga ?? 0) }}" min="0" required
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20">
        @error('harga')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-medium text-slate-700">Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $sparepart->stok ?? 0) }}" min="0" required
               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20">
        @error('stok')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
</div>
