<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'SAAS CASH TRACKER'))</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gray-100 font-sans text-gray-900">
    <header class="bg-purple-950 px-4 py-4 shadow-md">

        <div class="mx-auto flex max-w-6xl flex-col items-center gap-4 sm:flex-row sm:justify-between">
        
            <a href="{{ url('/') }}" class="block w-full max-w-64">
                <img src="{{ asset('img/logo.svg') }}" alt="CashTracker Logo" class="block w-full">
            </a>
            
            <nav aria-label="Navegación de cuenta" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center sm:gap-3">
                <a href="{{ url(route("login")) }}" class="rounded-lg px-4 py-2 text-center font-semibold text-white transition hover:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-white">Iniciar sesión</a>
                <a href="{{ url(route("register")) }}" class="rounded-lg bg-white px-4 py-2 text-center font-semibold text-purple-950 transition hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-white">Crear cuenta</a>
            </nav>
        </div>
    </header>
    <div class="px-4 py-10 sm:py-14">
        @yield('content')
    </div>
</body>
</html>
