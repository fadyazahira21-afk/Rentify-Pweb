@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <x-header title="Katalog Barang" :subtitle="$products->total() . ' barang ditemukan'" />

    <form method="GET" class="card mb-5 flex flex-col gap-3 p-3 sm:flex-row">
        <label class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" />
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari barang..." aria-label="Cari barang" class="input !pl-10">
        </label>
        <select name="category" aria-label="Kategori" class="input sm:!w-60">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary">Cari</button>
    </form>

    <div class="mb-6 flex flex-wrap gap-2">
        @php $chip = 'rounded-full border px-4 py-1.5 text-sm font-semibold transition '; @endphp
        @php $on = 'border-brand-600 bg-brand-600 text-white'; $off = 'border-slate-200 bg-white text-slate-600 hover:border-brand-300 hover:text-brand-700'; @endphp
        <a href="{{ route('catalog.index', array_filter(['q' => request('q')])) }}" class="{{ $chip . (request('category') ? $off : $on) }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', array_filter(['q' => request('q'), 'category' => $category->id])) }}"
               class="{{ $chip . (request('category') == $category->id ? $on : $off) }}">{{ $category->name }}</a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="card">
            <x-empty text="Barang tidak ditemukan.">
                <a href="{{ route('catalog.index') }}" class="btn-light mt-4">Reset pencarian</a>
            </x-empty>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif

    <div class="mt-8">{{ $products->links() }}</div>
@endsection
