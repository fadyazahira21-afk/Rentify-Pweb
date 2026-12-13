@extends('layouts.app')
 
@section('title', 'Kelola Sewa')
 
@section('content')
    <div class="flex justify-between items-center mb-5 flex-wrap gap-3">
        <h1 class="text-2xl font-bold">Kelola Sewa</h1>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2
                text-sm">
                <option value="">Semua status</option>
                @foreach (['menunggu', 'disewa', 'dikembalikan', 'ditolak'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            <button class="bg-violet-600 text-white px-4 py-2 rounded-lg
                text-sm">Filter</button>
        </form>
    </div>
 
    <div class="bg-white rounded-xl border border-slate-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Penyewa</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="px-4 py-3">{{ $booking->booking_code }}</td>
                        <td class="px-4 py-3">{{ $booking->user->name }}</td>
                        <td class="px-4 py-3">
                            {{ $booking->start_date->format('d/m/Y') }} –
                            {{ $booking->end_date->format('d/m/Y') }}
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
                               class="text-violet-700">Proses</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">
                        Tidak ada data.
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
 
    <div class="mt-5">{{ $bookings->links() }}</div>
@endsection
