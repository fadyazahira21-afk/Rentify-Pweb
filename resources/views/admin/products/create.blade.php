@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-header title="Tambah Barang" />

        <form method="POST" action="{{ route('admin.products.store') }}" class="card space-y-5 p-6 sm:p-8">
            @csrf
            @include('admin.products._form')
            <div class="flex gap-3 border-t border-slate-100 pt-5">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
