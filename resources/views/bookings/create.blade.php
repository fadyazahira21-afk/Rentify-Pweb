@extends('layouts.app')

@section('title', 'Ajukan Sewa')

@section('content')
    <x-header title="Ajukan Sewa" subtitle="Tentukan tanggal, pilih barang, lalu kirim pengajuan." />

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form id="booking-form" method="POST" action="{{ route('bookings.store') }}" class="grid items-start gap-6 lg:grid-cols-3">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <div class="card grid gap-4 p-6 sm:grid-cols-2">
                <div>
                    <label class="label" for="start_date">Tanggal mulai</label>
                    <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required class="input">
                </div>
                <div>
                    <label class="label" for="end_date">Tanggal selesai</label>
                    <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" min="{{ now()->toDateString() }}" required class="input">
                </div>
            </div>

            <div class="card overflow-hidden">
                <p class="border-b border-slate-100 px-6 py-4 font-bold text-slate-900">Pilih barang</p>
                <div class="divide-y divide-slate-100">
                    @foreach ($products as $product)
                        <div class="item flex items-center gap-4 px-4 py-4 transition sm:px-6">
                            <x-product-image :product="$product" class="hidden h-16 w-16 shrink-0 rounded-xl sm:block" />
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                <p class="text-sm text-slate-500">
                                    Rp {{ number_format($product->price_per_day, 0, ',', '.') }}/hari · stok {{ $product->stock }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1">
                                <button type="button" data-step="-1" class="btn-light h-9 w-9 !p-0" aria-label="Kurangi {{ $product->name }}">−</button>
                                <input type="number" name="quantities[{{ $product->id }}]" min="0" max="{{ min($product->stock, 20) }}"
                                       data-price="{{ (float) $product->price_per_day }}" aria-label="Jumlah {{ $product->name }}"
                                       value="{{ old('quantities.' . $product->id, $selected == $product->id ? 1 : 0) }}"
                                       class="input !w-14 !px-1 text-center font-bold">
                                <button type="button" data-step="1" class="btn-light h-9 w-9 !p-0" aria-label="Tambah {{ $product->name }}">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <x-aturan-sewa />

            <div class="card p-6">
                <label class="label" for="note">Catatan (opsional)</label>
                <textarea id="note" name="note" rows="3" maxlength="500" class="input">{{ old('note') }}</textarea>
            </div>
        </div>

        <aside class="card p-6 lg:sticky lg:top-24">
            <p class="font-bold text-slate-900">Ringkasan</p>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Jumlah barang</dt><dd id="sum-qty" class="font-semibold">0</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Durasi</dt><dd id="sum-days" class="font-semibold">—</dd></div>
            </dl>
            <div class="mt-4 border-t border-dashed border-slate-200 pt-4">
                <p class="text-sm text-slate-500">Perkiraan biaya</p>
                <p id="sum-total" class="text-3xl font-extrabold text-brand-700">—</p>
            </div>
            <button class="btn-primary mt-5 w-full !py-3">Kirim Pengajuan</button>
            <p class="mt-3 text-center text-xs text-slate-400">Pengajuan menunggu persetujuan admin.</p>
        </aside>
    </form>
@endsection

@push('scripts')
<script>
    (() => {
        const form = document.getElementById('booking-form');
        const inputs = [...form.querySelectorAll('input[data-price]')];
        const start = form.start_date, end = form.end_date;

        const update = () => {
            if (start.value) end.min = start.value;
            const days = start.value && end.value
                ? Math.round((new Date(end.value) - new Date(start.value)) / 86400000) + 1
                : 0;
            let qty = 0, perDay = 0;
            inputs.forEach(input => {
                const n = Math.max(0, parseInt(input.value) || 0);
                qty += n;
                perDay += n * input.dataset.price;
                input.closest('.item').classList.toggle('bg-brand-50', n > 0);
            });
            document.getElementById('sum-qty').textContent = qty;
            document.getElementById('sum-days').textContent = days > 0 ? days + ' hari' : '—';
            document.getElementById('sum-total').textContent =
                days > 0 ? 'Rp ' + (perDay * days).toLocaleString('id-ID') : '—';
        };

        form.addEventListener('click', e => {
            const button = e.target.closest('[data-step]');
            if (!button) return;
            const input = button.parentElement.querySelector('input');
            input.value = Math.min(+input.max, Math.max(0, (parseInt(input.value) || 0) + +button.dataset.step));
            update();
        });
        form.addEventListener('input', update);
        update();
    })();
</script>
@endpush
