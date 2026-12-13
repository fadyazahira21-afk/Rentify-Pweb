@if ($errors->any())
    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
 
<div>
    <label class="block text-sm font-medium mb-1">Nama kategori</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{
                  old('description', $category->description ?? '') }}</textarea>
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1"
           @checked(old('is_active', $category->is_active ?? true))>
    Aktif
</label>
