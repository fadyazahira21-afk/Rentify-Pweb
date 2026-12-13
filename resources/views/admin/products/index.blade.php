@extends('layouts.app')
 
@section('title', 'Barang')
 
@section('content')
    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold">Barang</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-violet-600 text-white px-4
            py-2 rounded-lg text-sm">+ Tambah</a>
    </div>
 
    <div class="bg-white rounded-xl border border-slate-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tarif/hari</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-3">{{ $product->name }}</td>
                        <td class="px-4 py-3">{{ $product->category->name }}</td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($product->price_per_day, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">{{ $product->stock }}</td>
                        <td class="px-4 py-3">{{ $product->is_active ? 'Aktif' : 'Nonaktif'
                            }}</td>
                        <td class="px-4 py-3 text-right flex gap-3 justify-end">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-violet-700">Edit</a>
                            <form method="POST"
                                  action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Hapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
 
    <div class="mt-5">{{ $products->links() }}</div>
@endsection
