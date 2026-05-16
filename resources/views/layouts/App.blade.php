<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRUD Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    @auth
    <nav class="bg-blue-600 shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <span class="text-white font-bold text-lg">
                CRUD Mahasiswa
            </span>
            <div class="flex items-center gap-4">
                <span class="text-blue-100 text-sm">
                    Halo, <strong>{{ Auth::user()->nama ?? Auth::user()->username }}</strong>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-1.5 rounded-md transition duration-200">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    {{-- MAIN CONTENT --}}
    <main class="container mx-auto px-4 py-8">

        {{-- Flash Message: Success --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-700 font-bold ml-4">&times;</button>
            </div>
        @endif

        {{-- Flash Message: Error --}}
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-700 font-bold ml-4">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>