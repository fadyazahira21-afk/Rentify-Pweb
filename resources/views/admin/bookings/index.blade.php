@extends('layouts.app')

@section('title', 'Kelola Sewa')

@section('content')
    <x-header title="Kelola Sewa" subtitle="Verifikasi pembayaran, persetujuan, dan pengembalian." />

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'disewa' => 'Disewa', 'dikembalikan' => 'Dikembalikan', 'ditolak' => 'Ditolak'] as $value => $label)
            <a href="{{ route('admin.bookings.index', array_filter(['status' => $value])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ request('status', '') == $value ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-brand-300' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="card overflow-x-auto">
        @if ($bookings->isEmpty())
            <x-empty text="Tidak ada data." />
        @else
            <table class="table-modern">
                <thead>
                    <tr><th>Kode</th><th>Penyewa</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="font-bold text-slate-900">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->start_date->format('d/m/Y') }} – {{ $booking->end_date->format('d/m/Y') }}</td>
                            <td class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td><x-badge :booking="$booking" /></td>
                            <td class="text-right"><a href="{{ route('bookings.show', $booking) }}" class="btn-light !py-1.5">Proses</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="mt-6">{{ $bookings->links() }}</div>
@endsection
