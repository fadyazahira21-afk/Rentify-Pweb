<header class="bg-white border-b border-slate-100">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center gap-5 text-sm flex-wrap">
        <a href="{{ route('home') }}" class="text-xl font-bold text-violet-700">Rentify</a>
        <a href="{{ route('catalog.index') }}" class="hover:text-violet-700">Katalog</a>
 
        @auth
            <a href="{{ route('dashboard') }}" class="hover:text-violet-700">Dashboard</a>
            <a href="{{ route('bookings.index') }}" class="hover:text-violet-700">Sewa
                Saya</a>
 
            @if (auth()->user()->isAdmin())
                <span class="text-slate-300">|</span>
                <a href="{{ route('admin.bookings.index') }}"
                    class="hover:text-violet-700">Kelola Sewa</a>
                <a href="{{ route('admin.categories.index') }}"
                    class="hover:text-violet-700">Kategori</a>
                <a href="{{ route('admin.products.index') }}"
                    class="hover:text-violet-700">Barang</a>
            @endif
 
            <div class="ml-auto flex items-center gap-4">
                <span class="text-slate-500">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:underline">Keluar</button>
                </form>
            </div>
        @else
            <div class="ml-auto flex items-center gap-4">
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}"
                   class="bg-violet-600 text-white px-3 py-2 rounded-lg">Daftar</a>
            </div>
        @endauth
    </div>
</header>
