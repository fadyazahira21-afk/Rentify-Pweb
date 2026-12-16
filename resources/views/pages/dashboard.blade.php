@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-header :title="'Halo, ' . auth()->user()->name . ' 👋'" subtitle="Ringkasan aktivitas sewa.">
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.bookings.index') }}" class="btn-primary">Kelola Sewa</a>
        @else
            <a href="{{ route('bookings.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Ajukan Sewa</a>
        @endif
    </x-header>

    @php
        $styles = [
            ['box', 'bg-brand-50 text-brand-600'], ['users', 'bg-sky-50 text-sky-600'],
            ['clock', 'bg-amber-50 text-amber-600'], ['check', 'bg-emerald-50 text-emerald-600'],
        ];
    @endphp
    <div class="mb-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($cards as $label => $value)
            @php [$icon, $color] = $styles[$loop->index % 4]; @endphp
            <div class="card p-5">
                <span class="grid h-11 w-11 place-items-center rounded-xl {{ $color }}"><x-icon :name="$icon" /></span>
                <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $value }}</p>
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-4 text-xl font-extrabold text-slate-900">Sewa Terbaru</h2>
    <div class="card divide-y divide-slate-100 overflow-hidden">
        @forelse ($latest as $booking)
            <a href="{{ route('bookings.show', $booking) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-brand-50/50">
                <span class="hidden h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-500 sm:grid"><x-icon name="calendar" /></span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-bold text-slate-900">{{ $booking->booking_code }}</span>
                    <span class="block text-xs text-slate-500">{{ $booking->user->name }} · {{ $booking->start_date->format('d/m/Y') }}</span>
                </span>
                <x-badge :booking="$booking" />
            </a>
        @empty
            <x-empty text="Belum ada data sewa." />
        @endforelse
    </div>
@endsection
