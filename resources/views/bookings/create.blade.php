@extends('layouts.app')
 
@section('title', 'Ajukan Sewa')
 
@section('content')
    <h1 class="text-2xl font-bold mb-5">Ajukan Sewa</h1>
 
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm
            text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
 
    <form method="POST" action="{{ route('bookings.store') }}"
          class="bg-white rounded-xl border border-slate-100 p-6 space-y-5">
        @csrf
 
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}"
                    required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
 
        <div>
            <p class="text-sm font-medium mb-2">Pilih barang (isi jumlah, 0 = tidak
                disewa)</p>
            <div class="border rounded-lg divide-y">
                @foreach ($products as $product)
                    <div class="flex items-center justify-between px-4 py-3 text-sm">
                        <div>
                            <p class="font-medium">{{ $product->name }}</p>
                            <p class="text-slate-500">
                                Rp {{ number_format($product->price_per_day, 0, ',', '.')
                                    }}/hari
                                · stok {{ $product->stock }}
                            </p>
                        </div>
                        <input type="number" name="quantities[{{ $product->id }}]"
                               min="0" max="{{ min($product->stock, 20) }}"
                               value="{{ old('quantities.' . $product->id, $selected ==
                                   $product->id ? 1 : 0) }}"
                               class="w-20 rounded-lg border border-slate-300 px-2 py-1">
                    </div>
                @endforeach
            </div>
        </div>
 
        <div>
            <label class="block text-sm font-medium mb-1">Catatan (opsional)</label>
            <textarea name="note" rows="3" class="w-full rounded-lg border border-slate-300
                px-3 py-2 text-sm">{{ old('note') }}</textarea>
        </div>
 
        <button class="bg-violet-600 text-white px-4 py-2 rounded-lg text-sm">Kirim
            Pengajuan</button>
    </form>
@endsection
