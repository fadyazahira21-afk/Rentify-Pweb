@extends('layouts.app')
 
@section('title', $product->name)
 
@section('content')
    <div class="grid md:grid-cols-2 gap-8 bg-white rounded-xl border border-slate-100 p-6">
        <img class="w-full rounded-xl object-cover"
             src="{{ $product->image ?: 'https://placehold.co/800x600?text=Rentify' }}"
             alt="{{ $product->name }}">
 
        <div>
            <p class="text-violet-700 text-sm">{{ $product->category->name }}</p>
            <h1 class="text-3xl font-bold my-2">{{ $product->name }}</h1>
            @if ($avgRating)
                <p class="text-sm mb-2">Rating: <strong>{{ number_format($avgRating, 1)
                    }}</strong> / 5</p>
            @endif
            <p class="text-slate-600 mb-4">{{ $product->description }}</p>
            <p class="text-xl font-semibold">
                Rp {{ number_format($product->price_per_day, 0, ',', '.') }} / hari
            </p>
            <p class="text-sm text-slate-500 mt-1">Stok tersedia: {{ $product->stock }}</p>
 
            @auth
                @if ($product->stock > 0)
                    <a href="{{ route('bookings.create', ['product' => $product->id]) }}"
                       class="inline-block mt-5 bg-violet-600 text-white px-4 py-2
                           rounded-lg text-sm">Sewa Barang</a>
                @else
                    <p class="mt-5 text-red-600 text-sm">Stok sedang habis.</p>
                @endif
            @else
                <a href="{{ route('login') }}" class="inline-block mt-5 bg-violet-600
                    text-white px-4 py-2 rounded-lg text-sm">
                    Masuk untuk menyewa
                </a>
            @endauth
        </div>
    </div>
 
    <div class="mt-8">
        <h2 class="text-lg font-bold mb-3">Ulasan Terbaru</h2>
        @forelse ($reviews as $review)
            <div class="bg-white rounded-xl border border-slate-100 p-4 mb-3 text-sm">
                <p class="font-semibold">{{ $review->user->name }} · {{ $review->rating
                    }}/5</p>
                @if ($review->comment)
                    <p class="text-slate-600">{{ $review->comment }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada ulasan.</p>
        @endforelse
    </div>
@endsection
