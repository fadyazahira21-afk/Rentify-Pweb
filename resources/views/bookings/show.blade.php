@extends('layouts.app')

@section('title', 'Detail Sewa')

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $isOwner = $booking->user_id === auth()->id();
        $activePayment = $booking->payments->whereIn('status', ['menunggu', 'terverifikasi'])->first();
        $totalPenalty = $booking->penalties->sum('amount');
        $step = ['menunggu' => 1, 'disewa' => 2, 'dikembalikan' => 3][$booking->status] ?? 0;
        $paymentColor = ['menunggu' => 'bg-amber-100 text-amber-800', 'terverifikasi' => 'bg-emerald-100 text-emerald-800', 'ditolak' => 'bg-rose-100 text-rose-800'];
    @endphp

    <a href="{{ $isAdmin ? route('admin.bookings.index') : route('bookings.index') }}"
       class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-brand-700">
        <x-icon name="back" class="h-4 w-4" /> Kembali
    </a>

    <x-header :title="$booking->booking_code" :subtitle="'Penyewa: ' . $booking->user->name">
        <x-badge :booking="$booking" />
    </x-header>

    {{-- Progres status --}}
    @if ($step)
        <ol class="card mb-6 grid grid-cols-3 gap-2 p-5 text-center text-xs font-semibold sm:text-sm">
            @foreach (['Diajukan', 'Disewa', 'Dikembalikan'] as $label)
                <li class="{{ $loop->iteration <= $step ? 'text-brand-700' : 'text-slate-400' }}">
                    <div class="mb-3 h-1.5 rounded-full {{ $loop->iteration <= $step ? 'bg-gradient-to-r from-brand-700 to-brand-500' : 'bg-slate-100' }}"></div>
                    {{ $label }}
                </li>
            @endforeach
        </ol>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <div class="card grid grid-cols-3 gap-4 p-6 text-sm">
                <div><p class="text-slate-500">Tanggal mulai</p><p class="mt-1 font-bold text-slate-900">{{ $booking->start_date->format('d/m/Y') }}</p></div>
                <div><p class="text-slate-500">Tanggal selesai</p><p class="mt-1 font-bold text-slate-900">{{ $booking->end_date->format('d/m/Y') }}</p></div>
                <div><p class="text-slate-500">Durasi</p><p class="mt-1 font-bold text-slate-900">{{ $booking->total_days }} hari</p></div>
                @if ($booking->note)
                    <div class="col-span-3 border-t border-slate-100 pt-4"><p class="text-slate-500">Catatan</p><p class="mt-1">{{ $booking->note }}</p></div>
                @endif
            </div>

            {{-- Daftar barang --}}
            <div class="card overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr><th>Barang</th><th>Tarif/hari</th><th>Jumlah</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($booking->products as $product)
                            <tr>
                                <td class="font-bold text-slate-900">{{ $product->name }}</td>
                                <td>Rp {{ number_format($product->pivot->price_per_day, 0, ',', '.') }}</td>
                                <td>{{ $product->pivot->quantity }}</td>
                                <td class="font-semibold">Rp {{ number_format($product->pivot->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pengajuan pengembalian oleh penyewa --}}
            @if ($isOwner && !$isAdmin && $booking->status === 'disewa')
                <div class="card p-6 text-sm">
                    <p class="font-bold text-slate-900">Pengembalian Barang</p>
                    @if ($booking->awaitingReturnCheck())
                        <p class="mt-1 text-slate-600">Diajukan pada {{ $booking->return_requested_at->format('d/m/Y') }}. Menunggu admin mengecek barang dan mengonfirmasi.</p>
                    @else
                        <p class="mt-1 text-slate-600">Bawa barang ke toko, lalu ajukan pengembalian. Status berubah setelah admin mengecek barang.</p>
                        <form method="POST" action="{{ route('bookings.request-return', $booking) }}" class="mt-4"
                              onsubmit="return confirm('Ajukan pengembalian barang ini?')">
                            @csrf
                            @method('PATCH')
                            <button class="btn-primary">Ajukan Pengembalian</button>
                        </form>
                    @endif
                </div>
            @endif

            {{-- Pengembalian barang oleh admin --}}
            @if ($isAdmin && $booking->status === 'disewa')
                <form method="POST" action="{{ route('admin.bookings.return', $booking) }}" class="card grid gap-4 p-6 sm:grid-cols-3">
                    @csrf
                    @method('PATCH')
                    <p class="font-bold text-slate-900 sm:col-span-3">Catat Pengembalian</p>
                    @if ($booking->awaitingReturnCheck())
                        <p class="rounded-xl bg-orange-50 px-4 py-3 text-sm text-orange-800 sm:col-span-3">
                            Penyewa mengajukan pengembalian pada {{ $booking->return_requested_at->format('d/m/Y') }}. Cek barangnya, lalu konfirmasi.
                        </p>
                    @endif

                    <div>
                        <label class="label">Kondisi barang</label>
                        <select name="item_condition" class="input">
                            <option value="baik">Baik</option>
                            <option value="rusak ringan">Rusak ringan</option>
                            <option value="rusak berat">Rusak berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Denda kerusakan (Rp)</label>
                        <input type="number" name="damage_fee" min="0" value="0" class="input">
                    </div>
                    <div>
                        <label class="label">Catatan</label>
                        <input type="text" name="note" class="input">
                    </div>
                    <div class="sm:col-span-3"><button class="btn-primary">Konfirmasi Dikembalikan</button></div>
                </form>
            @endif

            {{-- Ulasan (hanya pemilik, setelah barang dikembalikan) --}}
            @if ($isOwner && $booking->status === 'dikembalikan')
                <div>
                    <h2 class="mb-3 text-lg font-extrabold text-slate-900">Ulasan Barang</h2>
                    @foreach ($booking->products as $product)
                        @php $review = $booking->reviews->firstWhere('product_id', $product->id); @endphp
                        <div class="card mb-3 p-5 text-sm">
                            <p class="mb-3 font-bold text-slate-900">{{ $product->name }}</p>
                            @if ($review)
                                <p>Ulasanmu: <span class="font-semibold text-amber-500">★ {{ $review->rating }}/5</span> — {{ $review->comment }}</p>
                            @else
                                <form method="POST" action="{{ route('reviews.store', [$booking, $product]) }}" class="grid gap-3 sm:grid-cols-4">
                                    @csrf
                                    <select name="rating" aria-label="Rating" class="input">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}">{{ $i }} / 5 ★</option>
                                        @endfor
                                    </select>
                                    <input type="text" name="comment" placeholder="Komentar (opsional)" class="input sm:col-span-2">
                                    <button class="btn-primary">Kirim Ulasan</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            {{-- Ringkasan biaya, pengembalian, dan denda --}}
            <div class="card p-6 text-sm">
                <p class="text-slate-500">Biaya sewa</p>
                <p class="text-3xl font-extrabold text-brand-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>

                @if ($booking->bookingReturn)
                    <div class="mt-4 space-y-2 border-t border-dashed border-slate-200 pt-4">
                        <p>Dikembalikan: {{ $booking->bookingReturn->returned_at->format('d/m/Y') }}
                           (terlambat {{ $booking->bookingReturn->late_days }} hari),
                           kondisi: {{ $booking->bookingReturn->item_condition }}</p>
                        @foreach ($booking->penalties as $penalty)
                            <p class="text-rose-700">Denda {{ $penalty->type }}:
                                <strong>Rp {{ number_format($penalty->amount, 0, ',', '.') }}</strong>
                                ({{ $penalty->description }})</p>
                        @endforeach
                        <p class="flex justify-between border-t border-slate-100 pt-3 text-base">
                            <span>Total bayar</span>
                            <strong class="text-slate-900">Rp {{ number_format($booking->total_price + $totalPenalty, 0, ',', '.') }}</strong>
                        </p>
                    </div>
                @endif
            </div>

            {{-- Pembayaran --}}
            <div class="card p-6 text-sm">
                <h2 class="mb-3 flex items-center gap-2 font-bold text-slate-900"><x-icon name="card" /> Pembayaran</h2>

                @forelse ($booking->payments as $payment)
                    <div class="mb-3 rounded-xl bg-slate-50 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold">{{ ucfirst($payment->method) }} · Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $paymentColor[$payment->status] ?? 'bg-slate-100' }}">{{ ucfirst($payment->status) }}</span>
                        </div>
                        @if ($payment->reference)
                            <p class="mt-1 break-all text-slate-500">Ref: {{ $payment->reference }}</p>
                        @endif

                        @if ($isAdmin && $payment->status === 'menunggu')
                            <div class="mt-3 flex gap-2">
                                <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-success w-full !py-2">Verifikasi</button>
                                </form>
                                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-danger w-full !py-2">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-slate-500">Belum ada pembayaran.</p>
                @endforelse

                @if ($isOwner && $booking->status === 'menunggu' && !$activePayment)
                    <form method="POST" action="{{ route('payments.store', $booking) }}" class="mt-4 space-y-3">
                        @csrf
                        <select name="method" aria-label="Metode pembayaran" class="input"
                                onchange="this.form.querySelectorAll('[data-method]').forEach(el => el.hidden = el.dataset.method !== this.value)">
                            <option value="transfer">Transfer bank</option>
                            <option value="e-wallet">E-wallet</option>
                            <option value="tunai">Tunai</option>
                        </select>
                        @foreach (config('toko.pembayaran') as $metode => $tujuan)
                            <div data-method="{{ $metode }}" @if ($metode !== 'transfer') hidden @endif class="rounded-xl border border-dashed border-brand-300 bg-brand-50 p-4">
                                <p class="text-slate-500">Bayar ke {{ $tujuan['label'] }}</p>
                                <p class="text-lg font-extrabold text-slate-900">{{ $tujuan['nomor'] }}</p>
                                <p class="text-slate-500">a.n. {{ $tujuan['nama'] }}</p>
                            </div>
                        @endforeach
                        <div data-method="tunai" hidden class="rounded-xl border border-dashed border-brand-300 bg-brand-50 p-4">
                            Bayar tunai langsung di {{ config('toko.alamat') }}.
                        </div>
                        <input type="text" name="reference" placeholder="No. referensi (opsional)" class="input">
                        <button class="btn-primary w-full">Kirim Pembayaran Rp {{ number_format($booking->total_price, 0, ',', '.') }}</button>
                    </form>
                @endif
            </div>

            {{-- Aksi admin --}}
            @if ($isAdmin && $booking->status === 'menunggu')
                <div class="card space-y-3 p-6">
                    <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn-success w-full">Setujui &amp; Serahkan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn-danger w-full">Tolak Sewa</button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
@endsection
