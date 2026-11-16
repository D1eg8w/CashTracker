@extends('layouts.base')

@section('content')
<main class="mx-auto w-full max-w-md rounded-2xl bg-white p-6 shadow-lg sm:p-8">
    <h1 class="text-3xl font-bold tracking-tight">@yield('title')</h1>
    @yield('auth-contents')
</main>
@endsection
