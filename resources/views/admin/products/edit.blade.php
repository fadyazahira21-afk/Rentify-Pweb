@extends('layouts.app')
 
@section('title', 'Edit Barang')
 
@section('content')
    <h1 class="text-2xl font-bold mb-5">Edit Barang</h1>
 
    <form method="POST" action="{{ route('admin.products.update', $product) }}"
          class="bg-white rounded-xl border border-slate-100 p-6 max-w-xl space-y-4">
        @csrf
        @method('PUT')
        @include('admin.products._form')
        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg text-sm">Simpan
            Perubahan</button>
    </form>
@endsection
