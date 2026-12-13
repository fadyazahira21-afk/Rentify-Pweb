@extends('layouts.app')
 
@section('title', 'Sewa Saya')
 
@section('content')
    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold">Sewa Saya</h1>
        <a href="{{ route('bookings.create') }}" class="bg-violet-600 text-white px-4 py-2
            rounded-lg text-sm">+ Ajukan Sewa</a>
    </div>
 
    <div class="bg-white rounded-xl border border-slate-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Barang</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="px-4 py-3">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3">
                            {{ $booking->start_date->format('d/m/Y') }} –
                            {{ $booking->end_date->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $booking->products->pluck('name')->join(', ') }}
                        </td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full {{ $booking->badgeClass()
                                }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="text-violet-700">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">
                        Belum ada sewa.
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
 
    <div class="mt-5">{{ $bookings->links() }}</div>
@endsection
