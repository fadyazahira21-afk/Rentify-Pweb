@props(['product'])
<a href="{{ route('catalog.show', $product) }}"
   class="card group flex flex-col overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10">
    <div class="relative">
        <x-product-image :product="$product" class="aspect-[4/3]" />
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 backdrop-blur">
            {{ $product->category->name }}
        </span>
    </div>
    <div class="flex flex-1 flex-col p-4">
        <h3 class="font-bold text-slate-900 group-hover:text-brand-700">{{ $product->name }}</h3>
        <p class="mt-1 text-xs font-medium {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
            {{ $product->stock > 0 ? 'Tersedia ' . $product->stock . ' unit' : 'Stok habis' }}
        </p>
        <div class="mt-auto flex items-end justify-between pt-4">
            <p class="text-lg font-extrabold text-brand-700">
                Rp {{ number_format($product->price_per_day, 0, ',', '.') }}
                <span class="text-xs font-medium text-slate-400">/hari</span>
            </p>
            <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                <x-icon name="arrow" class="h-4 w-4" />
            </span>
        </div>
    </div>
</a>
