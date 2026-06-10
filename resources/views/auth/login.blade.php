<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MotorSpare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-orange-900 antialiased">
    <div class="w-full max-w-md px-4">
        <div class="mb-8 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="MotorSpare Logo" class="mx-auto mb-4 h-20 w-20 rounded-2xl shadow-lg">
            <h1 class="text-2xl font-bold text-white">MotorSpare</h1>
            <p class="mt-1 text-sm text-slate-300">Sistem Inventory Sparepart Motor</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-2xl">
            <h2 class="mb-6 text-lg font-semibold text-slate-800">Masuk ke Akun Anda</h2>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm transition focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-500/20"
                           placeholder="••••••••">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember" class="rounded border-slate-300 text-orange-500 focus:ring-orange-500">
                    <label for="remember" class="text-sm text-slate-600">Ingat saya</label>
                </div>
                <button type="submit"
                        class="w-full rounded-xl bg-orange-500 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                    Login
                </button>
            </form>
        </div>
    </div>
</body>
</html>
