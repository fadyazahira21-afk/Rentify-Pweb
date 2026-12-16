@props(['product'])
{{-- Kalau gambar kosong atau gagal dimuat, latar gradasi + inisial tetap terlihat --}}
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-gradient-to-br from-brand-100 to-orange-100']) }}>
    <span class="absolute inset-0 grid place-items-center text-5xl font-extrabold text-brand-300">
        {{ mb_substr($product->name, 0, 1) }}
    </span>
    @if ($product->image)
        <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy"
             onerror="this.remove()"
             class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
    @endif
</div>
