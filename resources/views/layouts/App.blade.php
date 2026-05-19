<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-bold">
                <span>🎓</span>
                <span>SIAKAD</span>
            </a>

            {{-- Menu --}}
            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                    class="hover:text-blue-200 transition {{ request()->routeIs('dashboard') ? 'border-b-2 border-white pb-0.5' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('mahasiswa.index') }}"
                    class="hover:text-blue-200 transition {{ request()->routeIs('mahasiswa.*') ? 'border-b-2 border-white pb-0.5' : '' }}">
                    Mahasiswa
                </a>
                <a href="{{ route('dosen.index') }}"
                    class="hover:text-blue-200 transition {{ request()->routeIs('dosen.*') ? 'border-b-2 border-white pb-0.5' : '' }}">
                    Dosen
                </a>
                <a href="{{ route('mata_kuliah.index') }}"
                    class="hover:text-blue-200 transition {{ request()->routeIs('mata_kuliah.*') ? 'border-b-2 border-white pb-0.5' : '' }}">
                    Mata Kuliah
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1.5 rounded-md transition">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-4 py-8">

        {{-- Flash Message: Success --}}
        @if (session('success'))
        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="font-semibold">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">✕</button>
        </div>
        @endif

        {{-- Flash Message: Error --}}
        @if (session('error'))
        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="font-semibold">✕</span>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">✕</button>
        </div>
        @endif

        @yield('content')

    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t mt-12 py-4">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} SIAKAD &middot; Built with Laravel & Tailwind CSS
        </div>
    </footer>

</body>
</html>