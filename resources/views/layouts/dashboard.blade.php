<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-gray-800 antialiased">

@php
    $menu = [
        ['route' => 'dashboard',     'label' => 'Dashboard',    'icon' => '🏠'],
    ];
    $hasSanda = \App\Models\Sanda::where('user_id', auth()->id())->exists();
    $menu[] = $hasSanda
        ? ['route' => 'sanda.view', 'label' => 'View Sanda', 'icon' => '📋']
        : ['route' => 'sanda.select', 'label' => 'Select Sanda', 'icon' => '✅'];
@endphp

{{-- dark overlay (mobile only) --}}
<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

{{-- SIDEBAR --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-[linear-gradient(180deg,#4f46e5,#9333ea_60%,#ec4899)] text-white shadow-2xl transition-transform duration-200 lg:translate-x-0">

    <div class="flex items-center gap-3 px-6 py-6">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 text-xl">👤</div>
        <span class="text-xl font-bold">Sanda App</span>
    </div>

    <nav class="flex-1 space-y-1 px-4">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 font-medium transition {{ request()->routeIs($item['route']) ? 'bg-white/25 shadow' : 'hover:bg-white/10' }}">
                <span class="text-lg">{{ $item['icon'] }}</span>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="border-t border-white/20 p-4">
        <div class="mb-3 px-2 text-sm">
            <div class="font-semibold">{{ auth()->user()->name }}</div>
            <div class="text-white/70">{{ auth()->user()->employee_code }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full rounded-xl bg-white/15 px-4 py-2.5 font-semibold transition hover:bg-white/25">
                🚪 Logout
            </button>
        </form>
    </div>
</aside>

{{-- MAIN AREA --}}
<div class="lg:pl-64">

    <header class="sticky top-0 z-20 flex items-center gap-3 bg-white px-4 py-3 shadow-sm sm:px-6">
        <button id="menuBtn" type="button" class="rounded-lg p-2 text-2xl hover:bg-gray-100 lg:hidden">☰</button>
        <h1 class="text-lg font-bold sm:text-xl">@yield('title', 'Dashboard')</h1>
        <span class="ml-auto hidden rounded-full bg-indigo-50 px-4 py-1.5 text-sm font-semibold text-indigo-700 sm:inline">
            👋 {{ auth()->user()->name }}
        </span>
    </header>

    <main class="p-4 sm:p-6">
        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    document.getElementById('menuBtn').addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>
</body>
</html>