@extends('layouts.app')
 
@section('title', 'Kategori')
 
@section('content')
    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold">Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-violet-600 text-white
            px-4 py-2 rounded-lg text-sm">+ Tambah</a>
    </div>
 
    <div class="bg-white rounded-xl border border-slate-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jumlah Barang</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-4 py-3">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->products_count }}</td>
                        <td class="px-4 py-3">{{ $category->is_active ? 'Aktif' : 'Nonaktif'
                            }}</td>
                        <td class="px-4 py-3 text-right flex gap-3 justify-end">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="text-violet-700">Edit</a>
                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $category)
                                      }}"
                                  onsubmit="return confirm('Hapus kategori ini?')">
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
 
    <div class="mt-5">{{ $categories->links() }}</div>
@endsection
