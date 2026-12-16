@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <x-auth-shell title="Daftar Akun Customer" subtitle="Cukup sebentar, lalu kamu bisa mulai menyewa.">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label" for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="input">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="input">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="input">
            </div>
            <button class="btn-primary w-full !py-3">Daftar</button>
        </form>
        <p class="mt-5 text-center text-sm text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">Masuk</a>
        </p>
    </x-auth-shell>
@endsection
