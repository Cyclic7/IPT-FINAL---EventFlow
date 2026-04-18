<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EventFlow') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-[Manrope] antialiased">
        <div class="ef-shell flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="mb-8 text-center">
                <span class="ef-pill">EventFlow Access</span>
                <a href="/">
                    <x-application-logo class="mx-auto mt-5 h-16 w-16 fill-current text-cyan-300" />
                </a>
                <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-white">Run events with clarity.</h1>
                <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-300">
                    Sign in to manage reports, publish events, and keep registrations moving without the usual admin chaos.
                </p>
            </div>

            <div class="w-full max-w-md overflow-hidden rounded-[2rem] border border-white/10 bg-white/95 px-6 py-6 shadow-2xl shadow-slate-950/30 backdrop-blur sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
