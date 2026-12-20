<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Hackuliner' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">
    <x-navbar />
    @auth
        <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm text-red-600">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="text-sm">Login</a>
        <a href="{{ route('register') }}" class="text-sm">Daftar</a>
    @endauth

    <main class="max-w-6xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>

</html>
