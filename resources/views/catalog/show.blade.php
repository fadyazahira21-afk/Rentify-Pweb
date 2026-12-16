@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('catalog.index') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-brand-700">
        <x-icon name="back" class="h-4 w-4" /> Kembali ke katalog
    </a>

    <div class="grid gap-8 lg:grid-cols-5">
        <div class="group lg:col-span-3">
            <x-product-image :product="$product" class="aspect-[4/3] rounded-3xl shadow-lg" />
        </div>

        <div class="card h-fit p-6 sm:p-8 lg:col-span-2">
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">{{ $product->category->name }}</span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $product->name }}</h1>
            @if ($avgRating)
                <p class="mt-2 text-sm text-slate-500">
                    <span class="text-amber-400">★</span>
                    <strong class="text-slate-800">{{ number_format($avgRating, 1) }}</strong> / 5
                </p>
            @endif
            <p class="mt-4 leading-relaxed text-slate-600">{{ $product->description }}</p>

            <div class="my-6 rounded-2xl bg-slate-50 p-4">
                <p class="text-3xl font-extrabold text-brand-700">
                    Rp {{ number_format($product->price_per_day, 0, ',', '.') }}
                    <span class="text-sm font-medium text-slate-400">/ hari</span>
                </p>
                <p class="mt-1 text-sm text-slate-500">Stok tersedia: {{ $product->stock }}</p>
            </div>

            @guest
                <a href="{{ route('login') }}" class="btn-primary w-full !py-3">Masuk untuk menyewa</a>
            @elseif (! auth()->user()->isAdmin())
                @if ($product->stock > 0)
                    <a href="{{ route('bookings.create', ['product' => $product->id]) }}" class="btn-primary w-full !py-3">
                        Sewa Barang <x-icon name="arrow" class="h-4 w-4" />
                    </a>
                @else
                    <p class="rounded-xl bg-rose-50 py-3 text-center text-sm font-semibold text-rose-700">Stok sedang habis.</p>
                @endif
            @endguest
        </div>
    </div>

    <x-aturan-sewa class="mt-8" />

    <section class="mt-10">
        <h2 class="mb-4 text-xl font-extrabold text-slate-900">Ulasan Terbaru</h2>
        @if ($reviews->isEmpty())
            <div class="card"><x-empty text="Belum ada ulasan." /></div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($reviews as $review)
                    <div class="card p-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-100 font-bold uppercase text-brand-700">{{ mb_substr($review->user->name, 0, 1) }}</span>
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $review->user->name }}</p>
                                <p class="text-sm text-amber-400" aria-label="{{ $review->rating }} dari 5">
                                    {{ str_repeat('★', $review->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $review->rating) }}</span>
                                </p>
                            </div>
                        </div>
                        @if ($review->comment)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
