@extends('layouts.app')
 
@section('title', 'Tambah Barang')
 
@section('content')
    <h1 class="text-2xl font-bold mb-5">Tambah Barang</h1>
 
    <form method="POST" action="{{ route('admin.products.store') }}"
          class="bg-white rounded-xl border border-slate-100 p-6 max-w-xl space-y-4">
        @csrf
        @include('admin.products._form')
        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg
            text-sm">Simpan</button>
    </form>
@endsection
