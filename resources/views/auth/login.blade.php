@extends('layouts.app')
 
@section('title', 'Masuk')
 
@section('content')
    <div class="max-w-md mx-auto bg-white rounded-xl border border-slate-100 p-6">
        <h1 class="text-xl font-bold mb-4">Masuk ke Rentify</h1>
 
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-lg
                    border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <button class="w-full bg-violet-600 text-white py-2 rounded-lg">Masuk</button>
        </form>
    </div>
@endsection
