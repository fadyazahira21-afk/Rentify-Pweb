@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="relative mb-12 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600 px-6 py-14 text-white sm:px-12 sm:py-20">
        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-orange-400/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-emerald-300/25 blur-3xl"></div>

        <div class="relative max-w-2xl">
            <p class="mb-4 inline-block rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold backdrop-blur">
                Sewa harian, tanpa perlu beli
            </p>
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Sewa kebutuhanmu dengan mudah.</h1>
            <p class="mt-4 text-lg text-brand-100">Kamera, perlengkapan outdoor, dan elektronik dalam satu tempat.</p>

            <form method="GET" action="{{ route('catalog.index') }}" class="mt-8 flex max-w-lg gap-2 rounded-2xl bg-white p-2 shadow-2xl">
                <label class="flex flex-1 items-center gap-2 pl-3 text-slate-400">
                    <x-icon name="search" />
                    <input type="text" name="q" placeholder="Mau sewa apa hari ini?" aria-label="Cari barang"
                           class="w-full min-w-0 bg-transparent py-2 text-sm text-slate-800 focus:outline-none">
                </label>
                <button class="btn-primary">Cari</button>
            </form>

            @if ($products->isNotEmpty())
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($products->pluck('category')->unique('id') as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                           class="rounded-full border border-white/25 px-4 py-1.5 text-sm font-medium transition hover:bg-white hover:text-brand-700">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mb-12 grid gap-4 md:grid-cols-3">
        @foreach ([
            ['search', 'Pilih barang', 'Telusuri katalog dan tentukan tanggal sewa. Bisa beberapa barang sekaligus.'],
            ['card', 'Kirim pembayaran', 'Bayar lewat transfer, e-wallet, atau tunai, lalu tunggu verifikasi admin.'],
            ['check', 'Pakai dan kembalikan', 'Ambil barang setelah disetujui, kembalikan tepat waktu, lalu beri ulasan.'],
        ] as [$icon, $title, $text])
            <div class="card flex gap-4 p-5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon :name="$icon" /></span>
                <div>
                    <p class="font-bold text-slate-900">{{ $loop->iteration }}. {{ $title }}</p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </section>

    <x-header title="Barang Terbaru" subtitle="Siap disewa kapan saja.">
        <a href="{{ route('catalog.index') }}" class="btn-light">Lihat Katalog <x-icon name="arrow" class="h-4 w-4" /></a>
    </x-header>

    @if ($products->isEmpty())
        <div class="card"><x-empty text="Belum ada barang tersedia." /></div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif
@endsection
