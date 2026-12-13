@if ($errors->any())
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
 
<div>
    <label class="block text-sm font-medium mb-1">Kategori</label>
    <select name="category_id" required class="w-full rounded-lg border border-slate-300
        px-3 py-2 text-sm">
        <option value="">— pilih —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Nama barang</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{
                  old('description', $product->description ?? '') }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium mb-1">URL gambar (opsional)</label>
    <input type="url" name="image" value="{{ old('image', $product->image ?? '') }}"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Tarif per hari (Rp)</label>
        <input type="number" name="price_per_day" min="0"
               value="{{ old('price_per_day', $product->price_per_day ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1"
           @checked(old('is_active', $product->is_active ?? true))>
    Aktif (tampil di katalog)
</label>
