@extends('layouts.auth')

@section('title', 'Iniciar sesión | ' . config('app.name', 'SAAS CASH TRACKER'))

@section('auth-contents')
    <form class="mt-8 space-y-5" novalidate>
        <div class="flex flex-col gap-2">
            <label class="text-sm font-semibold" for="email">Email</label>
            <input id="email" type="email" placeholder="Email de registro" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="email" tabindex="1">
        </div>
        <div class="flex flex-col gap-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="text-sm font-semibold" for="password">Contraseña</label>
                <a href="#" class="text-sm font-medium text-purple-950 hover:underline" tabindex="3">¿Olvidaste tu contraseña?</a>
            </div>
            <input id="password" type="password" placeholder="Contraseña" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="password" tabindex="2">
        </div>
        <input type="submit" value="Iniciar sesión" class="w-full cursor-pointer rounded-lg bg-purple-950 p-3 text-lg font-bold text-white transition hover:bg-purple-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
    </form>
    <p class="mt-6 text-center text-sm text-gray-600">¿No tienes cuenta? <a class="font-semibold text-purple-950 hover:underline" href="{{ url('/auth/register') }}">Regístrate</a></p>
@endsection
