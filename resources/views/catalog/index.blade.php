@extends('layouts.app')
 
@section('title', 'Katalog')
 
@section('content')
    <h1 class="text-2xl font-bold mb-5">Katalog Barang</h1>
 
    <form method="GET" class="flex gap-2 mb-6 flex-wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari barang..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2
            text-sm">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') ==
                    $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
    </form>
 
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-5">
        @forelse ($products as $product)
            <a href="{{ route('catalog.show', $product) }}"
               class="bg-white rounded-xl border border-slate-100 overflow-hidden">
                <img class="w-full h-36 object-cover"
                     src="{{ $product->image ?: 'https://placehold.co/600x400?text=Rentify'
                         }}"
                     alt="{{ $product->name }}">
                <div class="p-4">
                    <h2 class="font-semibold">{{ $product->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $product->category->name }}</p>
                    <p class="text-violet-700 font-medium mt-1">
                        Rp {{ number_format($product->price_per_day, 0, ',', '.') }}/hari
                    </p>
                    <p class="text-xs text-slate-500">Stok: {{ $product->stock }}</p>
                </div>
            </a>
        @empty
            <p class="text-slate-500">Barang tidak ditemukan.</p>
        @endforelse
    </div>
 
    <div class="mt-6">{{ $products->links() }}</div>
@endsection
