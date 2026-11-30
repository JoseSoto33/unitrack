<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 font-sans text-gray-900 antialiased">
    <nav class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="text-lg font-bold text-lime-700">UniTrack</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="font-medium text-gray-700 hover:text-lime-700">Dashboard</a>
                    <a href="{{ route('profile') }}" class="font-medium text-gray-700 hover:text-lime-700">Perfil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-lime-700">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-gray-700 hover:text-lime-700">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-lime-600 px-3 py-1.5 font-medium text-white hover:bg-lime-500">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
