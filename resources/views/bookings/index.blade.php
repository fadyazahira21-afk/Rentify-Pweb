@extends('layouts.app')

@section('title', 'Sewa Saya')

@section('content')
    <x-header title="Sewa Saya" subtitle="Riwayat dan status pengajuan sewamu.">
        <a href="{{ route('bookings.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Ajukan Sewa</a>
    </x-header>

    <div class="card overflow-x-auto">
        @if ($bookings->isEmpty())
            <x-empty text="Belum ada sewa.">
                <a href="{{ route('catalog.index') }}" class="btn-light mt-4">Lihat Katalog</a>
            </x-empty>
        @else
            <table class="table-modern">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="font-bold text-slate-900">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->start_date->format('d/m/Y') }} – {{ $booking->end_date->format('d/m/Y') }}</td>
                            <td class="max-w-[16rem] truncate">{{ $booking->products->pluck('name')->join(', ') }}</td>
                            <td class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td><x-badge :booking="$booking" /></td>
                            <td class="text-right"><a href="{{ route('bookings.show', $booking) }}" class="btn-light !py-1.5">Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="mt-6">{{ $bookings->links() }}</div>
@endsection
