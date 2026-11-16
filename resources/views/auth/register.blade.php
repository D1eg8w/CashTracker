@extends('layouts.auth')

@section('title', 'Crear cuenta | ' . config('app.name', 'SAAS CASH TRACKER'))

@section('auth-contents')
    <form class="mt-8 space-y-5" novalidate>
        <div class="space-y-2">
            <label class="block text-sm font-semibold" for="name">Nombre</label>
            <input id="name" type="text" placeholder="Tu nombre" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="name">
        </div>
        <div class="space-y-2">
            <label class="block text-sm font-semibold" for="email">Email</label>
            <input id="email" type="email" placeholder="Email de registro" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="email">
        </div>
        <div class="space-y-2">
            <label class="block text-sm font-semibold" for="password">Contraseña</label>
            <input id="password" type="password" placeholder="Contraseña" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="password">
        </div>
        <div class="space-y-2">
            <label class="block text-sm font-semibold" for="password_confirmation">Repetir contraseña</label>
            <input id="password_confirmation" type="password" placeholder="Repite tu contraseña" class="w-full rounded-lg border border-gray-300 p-3 focus:border-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-200" name="password_confirmation">
        </div>
        <input type="submit" value="Registrarme" class="w-full cursor-pointer rounded-lg bg-purple-950 p-3 text-lg font-bold text-white transition hover:bg-purple-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
    </form>
    <p class="mt-6 text-center text-sm text-gray-600">¿Ya tienes cuenta? <a class="font-semibold text-purple-950 hover:underline" href="{{ url('/auth/login') }}">Inicia sesión</a></p>
@endsection
