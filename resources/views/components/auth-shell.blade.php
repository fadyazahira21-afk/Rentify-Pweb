@props(['title', 'subtitle'])
<div class="card mx-auto grid max-w-4xl overflow-hidden md:grid-cols-2">
    <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600 p-10 text-white md:flex">
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-orange-400/30 blur-3xl"></div>
        <p class="relative text-xl font-extrabold">Rentify</p>
        <div class="relative">
            <p class="text-3xl font-extrabold leading-tight">Pakai saat butuh, tanpa harus beli.</p>
            <ul class="mt-6 space-y-3 text-sm text-brand-100">
                @foreach (['Sewa beberapa barang sekaligus', 'Biaya dihitung otomatis', 'Pantau status sewa kapan saja'] as $point)
                    <li class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4" /> {{ $point }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="p-6 sm:p-10">
        <h1 class="text-2xl font-extrabold text-slate-900">{{ $title }}</h1>
        <p class="mb-6 mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        {{ $slot }}
    </div>
</div>
