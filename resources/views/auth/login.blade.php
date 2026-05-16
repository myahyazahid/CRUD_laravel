<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CRUD Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-xl bg-white shadow-lg rounded-xl p-8">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Login
        </h2>

        {{-- Flash success (setelah logout) --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error login --}}
        @if($errors->has('login'))
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg text-sm">
                {{ $errors->first('login') }}
            </div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('login.post') }}">
            @csrf

            {{-- Username --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Username
                </label>

                @if($errors->has('username'))
                    <input type="text"
                        placeholder="Masukkan username..."
                        class="w-full px-4 py-2 border border-red-400 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        name="username"
                        value="{{ old('username', $rememberUsername) }}"
                        required>
                    <p class="mt-1 text-xs text-red-500">{{ $errors->first('username') }}</p>
                @else
                    <input type="text"
                        placeholder="Masukkan username..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        name="username"
                        value="{{ old('username', $rememberUsername) }}"
                        required>
                @endif
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input type="password"
                    placeholder="Masukkan password..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    name="password"
                    required>
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center gap-2">
                <input type="checkbox"
                    name="remember"
                    id="remember"
                    {{ $rememberUsername ? 'checked' : '' }}>
                <label for="remember" class="text-sm text-gray-600">Remember Me</label>
            </div>

            {{-- Tombol Login --}}
            <div class="flex gap-2 justify-center">
                <button type="submit"
                    class="w-64 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg transition duration-200">
                    Login
                </button>
            </div>

        </form>
    </div>

</body>
</html>