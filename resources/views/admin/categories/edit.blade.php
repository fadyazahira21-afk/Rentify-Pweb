@extends('layouts.app')
 
@section('title', 'Edit Kategori')
 
@section('content')
    <h1 class="text-2xl font-bold mb-5">Edit Kategori</h1>
 
    <form method="POST" action="{{ route('admin.categories.update', $category) }}"
          class="bg-white rounded-xl border border-slate-100 p-6 max-w-xl space-y-4">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg text-sm">Simpan
            Perubahan</button>
    </form>
@endsection
