@extends('layouts.app')
 
@section('title', 'Beranda')
 
@section('content')
    <section class="bg-violet-700 text-white rounded-2xl p-10 mb-8">
        <h1 class="text-3xl font-bold mb-3">Sewa kebutuhanmu dengan mudah.</h1>
        <p class="mb-5">Kamera, perlengkapan outdoor, dan elektronik dalam satu tempat.</p>
        <a href="{{ route('catalog.index') }}"
           class="inline-block bg-white text-violet-700 px-5 py-3 rounded-lg font-medium">
            Lihat Katalog
        </a>
    </section>
 
    <h2 class="text-xl font-bold mb-4">Barang Terbaru</h2>
 
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-5">
        @forelse ($products as $product)
            <a href="{{ route('catalog.show', $product) }}"
               class="bg-white rounded-xl border border-slate-100 overflow-hidden">
                <img class="w-full h-36 object-cover"
                     src="{{ $product->image ?: 'https://placehold.co/600x400?text=Rentify'
                         }}"
                     alt="{{ $product->name }}">
                <div class="p-4">
                    <h3 class="font-semibold">{{ $product->name }}</h3>
                    <p class="text-sm text-slate-500">{{ $product->category->name }}</p>
                    <p class="text-violet-700 font-medium mt-1">
                        Rp {{ number_format($product->price_per_day, 0, ',', '.') }}/hari
                    </p>
                </div>
            </a>
        @empty
            <p class="text-slate-500">Belum ada barang tersedia.</p>
        @endforelse
    </div>
@endsection
