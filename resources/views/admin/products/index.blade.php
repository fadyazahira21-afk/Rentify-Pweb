@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <x-header title="Barang" subtitle="Atur tarif, stok, dan ketersediaan.">
        <a href="{{ route('admin.products.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah</a>
    </x-header>

    <div class="card overflow-x-auto">
        <table class="table-modern">
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Tarif/hari</th><th>Stok</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-product-image :product="$product" class="h-12 w-16 shrink-0 rounded-lg" />
                                <span class="font-bold text-slate-900">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td class="font-semibold">Rp {{ number_format($product->price_per_day, 0, ',', '.') }}</td>
                        <td class="{{ $product->stock > 0 ? '' : 'font-bold text-rose-600' }}">{{ $product->stock }}</td>
                        <td><x-status :active="$product->is_active" /></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-light !py-1.5">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger !py-1.5">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
