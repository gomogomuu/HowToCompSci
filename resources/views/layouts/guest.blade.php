<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HowToComSci') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-300 antialiased bg-engineering-grid">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="text-center">
                <a href="/" class="inline-flex items-center gap-3">
                    <span class="w-10 h-10 border border-white/80 flex items-center justify-center font-mono text-sm font-bold text-white">HC</span>
                    <span class="font-sans font-bold text-lg tracking-wide text-white uppercase">HowToComSci</span>
                </a>
                <p class="mt-3 font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Secure Access // BINUS CS Hub</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-[#0E1012] border border-[#1F2428] shadow-none">
                {{ $slot }}
            </div>
            <p class="mt-6 font-mono text-xs text-gray-500">Freshman environment provisioning portal</p>
        </div>
    </body>
</html>