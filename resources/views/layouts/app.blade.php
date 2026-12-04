<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'KOPDES Inventori') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-800 text-white flex flex-col">
            <div class="h-16 flex items-center justify-center text-xl font-bold border-b border-slate-700">
                KOPDES
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">Dashboard</a>

                @if(in_array(Auth::user()->role, ['super_admin', 'admin']))
                    <div class="pt-4 pb-2 text-xs text-slate-400 uppercase tracking-wider">Master Data</div>
                    <a href="{{ route('kategori.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('kategori.*') ? 'bg-slate-700' : '' }}">Kategori</a>
                    <a href="{{ route('pemasok.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('pemasok.*') ? 'bg-slate-700' : '' }}">Pemasok</a>
                    <a href="{{ route('barang.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('barang.*') ? 'bg-slate-700' : '' }}">Barang</a>
                @endif

                <div class="pt-4 pb-2 text-xs text-slate-400 uppercase tracking-wider">Transaksi & Laporan</div>
                <a href="{{ route('transaksi.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('transaksi.*') ? 'bg-slate-700' : '' }}">Transaksi</a>
                <a href="{{ route('laporan.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('laporan.*') ? 'bg-slate-700' : '' }}">Laporan</a>

                @if(Auth::user()->role === 'super_admin')
                    <div class="pt-4 pb-2 text-xs text-slate-400 uppercase tracking-wider">Sistem</div>
                    <a href="{{ route('users.index') }}" class="block px-4 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('users.*') ? 'bg-slate-700' : '' }}">Manajemen User</a>
                @endif
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow flex items-center justify-between px-6">
                <div class="text-gray-700 font-semibold">@yield('title', 'Dashboard')</div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">
                        {{ Auth::user()->name }}
                        <span class="ml-1 px-2 py-1 text-xs font-bold rounded bg-blue-100 text-blue-800">
                            {{ strtoupper(Auth::user()->role) }}
                        </span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-semibold">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow-sm">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded shadow-sm">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
