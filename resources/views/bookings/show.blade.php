@extends('layouts.app')
 
@section('title', 'Detail Sewa')
 
@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $isOwner = $booking->user_id === auth()->id();
        $activePayment = $booking->payments->whereIn('status', ['menunggu',
            'terverifikasi'])->first();
        $totalPenalty = $booking->penalties->sum('amount');
    @endphp
 
    <div class="flex justify-between items-start mb-5">
        <div>
            <h1 class="text-2xl font-bold">{{ $booking->booking_code }}</h1>
            <p class="text-sm text-slate-500">Penyewa: {{ $booking->user->name }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $booking->badgeClass()
            }}">
            {{ ucfirst($booking->status) }}
        </span>
    </div>
 
    <div class="bg-white rounded-xl border border-slate-100 p-5 mb-5 grid md:grid-cols-3
        gap-4 text-sm">
        <div>
            <p class="text-slate-500">Tanggal mulai</p>
            <p class="font-semibold">{{ $booking->start_date->format('d/m/Y') }}</p>
        </div>
        <div>
            <p class="text-slate-500">Tanggal selesai</p>
            <p class="font-semibold">{{ $booking->end_date->format('d/m/Y') }}</p>
        </div>
        <div>
            <p class="text-slate-500">Durasi</p>
            <p class="font-semibold">{{ $booking->total_days }} hari</p>
        </div>
        @if ($booking->note)
            <div class="md:col-span-3">
                <p class="text-slate-500">Catatan</p>
                <p>{{ $booking->note }}</p>
            </div>
        @endif
    </div>
 
    {{-- Daftar barang --}}
    <div class="bg-white rounded-xl border border-slate-100 overflow-x-auto mb-5">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Barang</th>
                    <th class="px-4 py-3">Tarif/hari</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($booking->products as $product)
                    <tr>
                        <td class="px-4 py-3">{{ $product->name }}</td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($product->pivot->price_per_day, 0, ',', '.')
                                }}
                        </td>
                        <td class="px-4 py-3">{{ $product->pivot->quantity }}</td>
                        <td class="px-4 py-3 text-right">
                            Rp {{ number_format($product->pivot->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
 
    {{-- Ringkasan biaya, pengembalian, dan denda --}}
    <div class="bg-white rounded-xl border border-slate-100 p-5 mb-5 text-sm space-y-1">
        <p>Biaya sewa:
            <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>
 
        @if ($booking->bookingReturn)
            <p>Dikembalikan: {{ $booking->bookingReturn->returned_at->format('d/m/Y') }}
               (terlambat {{ $booking->bookingReturn->late_days }} hari),
               kondisi: {{ $booking->bookingReturn->item_condition }}</p>
            @foreach ($booking->penalties as $penalty)
                <p>Denda {{ $penalty->type }}:
                    <strong>Rp {{ number_format($penalty->amount, 0, ',', '.') }}</strong>
                    ({{ $penalty->description }})</p>
            @endforeach
            <p>Total bayar:
                <strong>Rp {{ number_format($booking->total_price + $totalPenalty, 0, ',',
                    '.') }}</strong></p>
        @endif
    </div>
 
    {{-- Pembayaran --}}
    <div class="bg-white rounded-xl border border-slate-100 p-5 mb-5 text-sm">
        <h2 class="font-bold mb-3">Pembayaran</h2>
 
        @forelse ($booking->payments as $payment)
            <div class="flex items-center justify-between border-b py-2">
                <div>
                    <p>{{ ucfirst($payment->method) }} · Rp {{
                        number_format($payment->amount, 0, ',', '.') }}</p>
                    @if ($payment->reference)
                        <p class="text-slate-500">Ref: {{ $payment->reference }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 rounded-full bg-slate-100">{{
                        ucfirst($payment->status) }}</span>
 
                    @if ($isAdmin && $payment->status === 'menunggu')
                        <form method="POST" action="{{ route('admin.payments.verify',
                            $payment) }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-green-700">Verifikasi</button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.reject',
                            $payment) }}">
                            @csrf
                            @method('PATCH')
                            <button class="text-red-600">Tolak</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-slate-500">Belum ada pembayaran.</p>
        @endforelse
 
        @if ($isOwner && $booking->status === 'menunggu' && !$activePayment)
            <form method="POST" action="{{ route('payments.store', $booking) }}"
                  class="mt-4 grid md:grid-cols-3 gap-3">
                @csrf
                <select name="method" class="w-full rounded-lg border border-slate-300 px-3
                    py-2 text-sm">
                    <option value="transfer">Transfer bank</option>
                    <option value="e-wallet">E-wallet</option>
                    <option value="tunai">Tunai</option>
                </select>
                <input type="text" name="reference" placeholder="No. referensi (opsional)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <button class="bg-violet-600 text-white px-4 py-2 rounded-lg text-sm">
                    Kirim Pembayaran Rp {{ number_format($booking->total_price, 0, ',', '.')
                        }}
                </button>
            </form>
        @endif
    </div>
 
    {{-- Aksi admin --}}
    @if ($isAdmin)
        @if ($booking->status === 'menunggu')
            <div class="flex gap-3 mb-5">
                <form method="POST" action="{{ route('admin.bookings.approve', $booking)
                    }}">
                    @csrf
                    @method('PATCH')
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm">
                        Setujui &amp; Serahkan
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg
                        text-sm">Tolak</button>
                </form>
            </div>
        @elseif ($booking->status === 'disewa')
            <form method="POST" action="{{ route('admin.bookings.return', $booking) }}"
                  class="bg-white rounded-xl border border-slate-100 p-5 mb-5 grid
                      md:grid-cols-3 gap-3 text-sm">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block font-medium mb-1">Kondisi barang</label>
                    <select name="item_condition" class="w-full rounded-lg border
                        border-slate-300 px-3 py-2 text-sm">
                        <option value="baik">Baik</option>
                        <option value="rusak ringan">Rusak ringan</option>
                        <option value="rusak berat">Rusak berat</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Denda kerusakan (Rp)</label>
                    <input type="number" name="damage_fee" min="0" value="0" class="w-full
                        rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block font-medium mb-1">Catatan</label>
                    <input type="text" name="note" class="w-full rounded-lg border
                        border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-3">
                    <button class="bg-violet-600 text-white px-4 py-2 rounded-lg
                        text-sm">Tandai Dikembalikan</button>
                </div>
            </form>
        @endif
    @endif
 
    {{-- Ulasan (hanya pemilik, setelah barang dikembalikan) --}}
    @if ($isOwner && $booking->status === 'dikembalikan')
        <h2 class="font-bold mb-3">Ulasan Barang</h2>
        @foreach ($booking->products as $product)
            @php $review = $booking->reviews->firstWhere('product_id', $product->id);
                @endphp
            <div class="bg-white rounded-xl border border-slate-100 p-4 mb-3 text-sm">
                <p class="font-semibold mb-2">{{ $product->name }}</p>
 
                @if ($review)
                    <p>Ulasanmu: {{ $review->rating }}/5 — {{ $review->comment }}</p>
                @else
                    <form method="POST"
                          action="{{ route('reviews.store', [$booking, $product]) }}"
                          class="grid md:grid-cols-4 gap-3">
                        @csrf
                        <select name="rating" class="w-full rounded-lg border
                            border-slate-300 px-3 py-2 text-sm">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} / 5</option>
                            @endfor
                        </select>
                        <input type="text" name="comment" placeholder="Komentar (opsional)"
                               class="md:col-span-2 w-full rounded-lg border
                                   border-slate-300 px-3 py-2 text-sm">
                        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg
                            text-sm">Kirim Ulasan</button>
                    </form>
                @endif
            </div>
        @endforeach
    @endif
 
    <a href="{{ $isAdmin ? route('admin.bookings.index') : route('bookings.index') }}"
       class="text-violet-700 text-sm">&larr; Kembali</a>
@endsection
