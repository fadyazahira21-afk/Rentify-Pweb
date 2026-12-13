@extends('layouts.app')
 
@section('title', 'Dashboard')
 
@section('content')
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <p class="text-slate-500 mb-6">Halo, {{ auth()->user()->name }}.</p>
 
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @foreach ($cards as $label => $value)
            <div class="bg-white rounded-xl border border-slate-100 p-5">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="text-3xl font-bold text-violet-700">{{ $value }}</p>
            </div>
        @endforeach
    </div>
 
    <h2 class="text-lg font-bold mb-3">Sewa Terbaru</h2>
    <div class="bg-white rounded-xl border border-slate-100 divide-y">
        @forelse ($latest as $booking)
            <a href="{{ route('bookings.show', $booking) }}"
               class="flex justify-between px-5 py-3 text-sm hover:bg-slate-50">
                <span>{{ $booking->booking_code }} — {{ $booking->user->name }}</span>
                <span class="px-2 py-0.5 rounded-full {{ $booking->badgeClass() }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </a>
        @empty
            <p class="px-5 py-4 text-sm text-slate-500">Belum ada data sewa.</p>
        @endforelse
    </div>
@endsection
