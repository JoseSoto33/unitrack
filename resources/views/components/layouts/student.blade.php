<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 font-sans text-gray-900 antialiased" x-data="{ sidebarOpen: false }">
    @auth
        <div class="flex items-center justify-between border-b border-stone-200 bg-white px-4 py-3 lg:hidden">
            <button type="button" x-on:click="sidebarOpen = !sidebarOpen" aria-label="Abrir menú" class="rounded-lg p-1 text-gray-600 hover:bg-stone-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
            <span class="text-lg font-bold text-lime-700">UniTrack</span>
        </div>

        <div x-show="sidebarOpen" x-on:click="sidebarOpen = false" x-cloak class="fixed inset-0 z-30 bg-black/30 lg:hidden"></div>

        <aside
            x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-stone-200 bg-white transition-transform lg:translate-x-0"
        >
            <div class="flex h-full flex-col">
                <div class="border-b border-stone-200 px-6 py-4">
                    <a href="{{ route('dashboard') }}" class="text-lg font-bold text-lime-700">UniTrack</a>
                </div>
                <nav class="flex flex-1 flex-col gap-1 px-3 py-4 text-sm">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('dashboard') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('careers') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('careers') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        Carreras
                    </a>
                    <a href="{{ route('periods') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('periods') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        Períodos
                    </a>
                    <a href="{{ route('subjects') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('subjects') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                        Materias
                    </a>
                    <a href="{{ route('activities') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('activities') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                        </svg>
                        Actividades
                    </a>
                    <a href="{{ route('schedules') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('schedules') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Horarios
                    </a>
                    <a href="{{ route('calendar') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('calendar') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                        </svg>
                        Calendario
                    </a>
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('profile') ? 'bg-lime-50 text-lime-700' : 'text-gray-700 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Perfil
                    </a>
                </nav>
                <div class="border-t border-stone-200 px-6 py-4">
                    <div class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</div>
                    <div class="text-[12px] text-gray-500">{{ auth()->user()->email }}</div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-lime-700">Salir</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="px-4 py-8 lg:ml-64">
            <div class="mx-auto max-w-5xl">
                {{ $slot }}
            </div>
        </main>
    @else
        <nav class="border-b border-stone-200 bg-white">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
                <a href="{{ route('home') }}" class="text-lg font-bold text-lime-700">UniTrack</a>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('login') }}" class="font-medium text-gray-700 hover:text-lime-700">Entrar</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-lime-600 px-3 py-1.5 font-medium text-white hover:bg-lime-500">Registrarse</a>
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-5xl px-4 py-8">
            {{ $slot }}
        </main>
    @endauth
</body>
</html>
