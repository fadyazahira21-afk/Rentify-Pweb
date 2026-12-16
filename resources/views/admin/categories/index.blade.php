@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <x-header title="Kategori" subtitle="Kelompokkan barang sewaan.">
        <a href="{{ route('admin.categories.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Tambah</a>
    </x-header>

    <div class="card overflow-x-auto">
        <table class="table-modern">
            <thead>
                <tr><th>Nama</th><th>Jumlah Barang</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td class="font-bold text-slate-900">{{ $category->name }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td><x-status :active="$category->is_active" /></td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn-light !py-1.5">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')">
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

    <div class="mt-6">{{ $categories->links() }}</div>
@endsection
