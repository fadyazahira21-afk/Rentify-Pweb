@php
    $links = [['Katalog', 'catalog.index', 'catalog.*']];
    if (auth()->check()) {
        $links[] = ['Dashboard', 'dashboard', 'dashboard'];
        if (auth()->user()->isAdmin()) {
            $links[] = ['Kelola Sewa', 'admin.bookings.index', 'admin.bookings.*'];
            $links[] = ['Kategori', 'admin.categories.index', 'admin.categories.*'];
            $links[] = ['Barang', 'admin.products.index', 'admin.products.*'];
        } else {
            $links[] = ['Sewa Saya', 'bookings.index', 'bookings.*'];
        }
    }
@endphp
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-lg">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 px-4 text-sm">
        <a href="{{ route('home') }}" class="flex h-16 items-center gap-2 text-xl font-extrabold tracking-tight text-slate-900">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-brand-700 to-brand-500 text-white shadow-lg shadow-brand-600/30">R</span>
            Rentify
        </a>

        <button type="button" class="ml-auto rounded-lg p-2 lg:hidden" aria-label="Menu" aria-expanded="false"
                onclick="const m = document.getElementById('menu'); m.classList.toggle('flex'); this.setAttribute('aria-expanded', m.classList.toggle('hidden') ? 'false' : 'true')">
            <x-icon name="menu" class="h-6 w-6" />
        </button>

        <div id="menu" class="hidden w-full flex-col gap-1 pb-4 lg:flex lg:w-auto lg:flex-1 lg:flex-row lg:items-center lg:pb-0">
            @foreach ($links as [$label, $route, $active])
                <a href="{{ route($route) }}"
                   class="rounded-lg px-3 py-2 font-semibold transition {{ request()->routeIs($active) ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    {{ $label }}
                </a>
            @endforeach

            <div class="flex items-center gap-3 border-t border-slate-100 pt-3 lg:ml-auto lg:border-0 lg:pt-0">
                @auth
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 font-bold uppercase text-brand-700"
                          title="{{ auth()->user()->name }}">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <span class="font-semibold text-slate-700 lg:hidden xl:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto lg:ml-0">
                        @csrf
                        <button class="flex items-center gap-1.5 rounded-lg px-2 py-2 font-semibold text-slate-500 hover:bg-rose-50 hover:text-rose-600">
                            <x-icon name="logout" class="h-4 w-4" /> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-light">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>
