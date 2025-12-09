<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Login Admin — Baraya Technology</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Inter, system-ui;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-sky-700 via-cyan-600 to-teal-500 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white/90 backdrop-blur-lg shadow-2xl rounded-2xl w-full max-w-md p-10">

        <!-- Logo -->
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-sky-600 to-teal-400
                        flex items-center justify-center text-white font-extrabold text-2xl">
                B
            </div>
            <h1 class="mt-4 text-xl font-bold text-gray-700">BARAYA TECHNOLOGY</h1>
            <p class="text-xs text-gray-500 mt-1">Admin Panel Login</p>
        </div>

        <!-- Error -->
        @if (session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-3 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="text-sm font-semibold text-gray-700">Username</label>
                <input type="text" name="username"
                    class="w-full p-3 mt-1 border border-gray-300 rounded-lg focus:ring-2
                              focus:ring-teal-400 outline-none"
                    placeholder="Masukkan username" required>
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-700">Password</label>
                <input type="password" name="password"
                    class="w-full p-3 mt-1 border border-gray-300 rounded-lg focus:ring-2
                              focus:ring-teal-400 outline-none"
                    placeholder="Masukkan password" required>
            </div>

            <button
                class="w-full bg-gradient-to-r from-teal-500 to-cyan-400 text-white font-semibold
                       py-3 rounded-lg shadow hover:opacity-90 transition">
                Login
            </button>

        </form>

        <!-- Tombol Kembali ke Dashboard -->
        <div class="mt-4 text-center">
            <a href="{{ route('company.index') }}"
                class="w-full inline-block bg-gradient-to-r from-teal-500 to-cyan-400 text-white font-semibold
              py-3 rounded-lg shadow hover:opacity-90 transition">
                Kembali ke Dashboard
            </a>
        </div>

        <p class="text-center text-xs text-gray-500 mt-6">
            © 2025 Baraya Technology • All Rights Reserved
        </p>

    </div>

</body>

</html>