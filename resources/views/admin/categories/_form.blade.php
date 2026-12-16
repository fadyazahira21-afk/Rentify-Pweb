@if ($errors->any())
    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
 
<div>
    <label class="label">Nama kategori</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
           class="input">
</div>
<div>
    <label class="label">Deskripsi</label>
    <textarea name="description" rows="3"
              class="input">{{
                  old('description', $category->description ?? '') }}</textarea>
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" class="h-4 w-4 accent-brand-600" name="is_active" value="1"
           @checked(old('is_active', $category->is_active ?? true))>
    Aktif
</label>
