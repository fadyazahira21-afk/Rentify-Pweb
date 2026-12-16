@if ($errors->any())
    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
 
<div>
    <label class="label">Kategori</label>
    <select name="category_id" required class="input">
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
    <label class="label">Nama barang</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
           class="input">
</div>
<div>
    <label class="label">Deskripsi</label>
    <textarea name="description" rows="3"
              class="input">{{
                  old('description', $product->description ?? '') }}</textarea>
</div>
<div>
    <label class="label">URL gambar (opsional)</label>
    <input type="url" name="image" value="{{ old('image', $product->image ?? '') }}"
           class="input">
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="label">Tarif per hari (Rp)</label>
        <input type="number" name="price_per_day" min="0"
               value="{{ old('price_per_day', $product->price_per_day ?? '') }}" required
               class="input">
    </div>
    <div>
        <label class="label">Stok</label>
        <input type="number" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}" required
               class="input">
    </div>
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" class="h-4 w-4 accent-brand-600" name="is_active" value="1"
           @checked(old('is_active', $product->is_active ?? true))>
    Aktif (tampil di katalog)
</label>
