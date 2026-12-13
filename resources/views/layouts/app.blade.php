<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') — Rentify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F8FC] text-slate-800 antialiased">
    @include('partials.nav')
 
    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50
                        px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50
                        px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
 
        @yield('content')
    </main>
</body>
</html>
