<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — Rentify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4', 400: '#2dd4bf',
                            500: '#14b8a6', 600: '#0d9488', 700: '#0f766e', 800: '#115e59', 900: '#134e4a',
                        },
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .card { @apply rounded-2xl border border-slate-200/70 bg-white shadow-sm; }
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-200 active:scale-[.98]; }
            .btn-primary { @apply btn bg-orange-600 text-white shadow-lg shadow-orange-600/25 hover:bg-orange-700 focus-visible:ring-orange-200; }
            .btn-light { @apply btn border border-slate-200 bg-white text-slate-700 hover:border-brand-300 hover:text-brand-700; }
            .btn-success { @apply btn bg-emerald-600 text-white hover:bg-emerald-700; }
            .btn-danger { @apply btn bg-rose-50 text-rose-700 hover:bg-rose-100; }
            .label { @apply mb-1.5 block text-sm font-semibold text-slate-700; }
            .input { @apply w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-100; }
            .error { @apply mt-1.5 text-sm text-rose-600; }
            .table-modern { @apply w-full whitespace-nowrap text-sm; }
            .table-modern th { @apply bg-slate-50 px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-500; }
            .table-modern td { @apply px-5 py-4; }
            .table-modern tbody tr { @apply border-t border-slate-100 transition hover:bg-brand-50/40; }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-700 antialiased">
    @include('partials.nav')

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:py-10">
        @foreach (['success' => ['check', 'border-emerald-200 bg-emerald-50 text-emerald-800'],
                   'error'   => ['alert', 'border-rose-200 bg-rose-50 text-rose-800']] as $key => [$icon, $style])
            @if (session($key))
                <div role="alert" class="mb-6 flex items-center gap-3 rounded-2xl border px-4 py-3.5 text-sm font-medium {{ $style }}">
                    <x-icon :name="$icon" />
                    <span class="flex-1">{{ session($key) }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-lg leading-none opacity-60 hover:opacity-100" aria-label="Tutup">&times;</button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    <footer class="mt-10 border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm sm:grid-cols-3">
            @foreach (['Alamat toko' => config('toko.alamat'), 'Jam buka' => config('toko.jam'), 'WhatsApp' => config('toko.wa')] as $judul => $isi)
                <div>
                    <p class="font-bold text-slate-900">{{ $judul }}</p>
                    <p class="mt-1 text-slate-500">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 border-t border-slate-100 px-4 py-5 text-sm text-slate-500 sm:flex-row">
            <p><span class="font-extrabold text-brand-700">Rentify</span> — sewa kamera, perlengkapan outdoor, dan elektronik.</p>
            <p>&copy; {{ date('Y') }} Kelompok 6</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
