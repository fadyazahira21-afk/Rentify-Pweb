@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <x-auth-shell title="Masuk ke Rentify" subtitle="Selamat datang kembali.">
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="input">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="h-4 w-4 accent-brand-600"> Ingat saya
            </label>
            <button class="btn-primary w-full !py-3">Masuk</button>
        </form>
        <p class="mt-5 text-center text-sm text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline">Daftar</a>
        </p>
    </x-auth-shell>
@endsection
