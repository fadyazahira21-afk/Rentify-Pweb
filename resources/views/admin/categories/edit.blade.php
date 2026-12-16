@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-header title="Edit Kategori" />

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card space-y-5 p-6 sm:p-8">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
            <div class="flex gap-3 border-t border-slate-100 pt-5">
                <button class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
