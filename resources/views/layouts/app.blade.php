<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($title ?? config('app.name', 'HowToComSci')) . ' — HowToComSci' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-engineering-grid text-gray-300 min-h-screen">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-[#1F2428] bg-[#0B0D0F]/80">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            @if(session('success'))
                <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="border border-emerald-500/40 bg-emerald-500/10 text-emerald-300 px-4 py-3 font-mono text-xs uppercase tracking-wider">{{ session('success') }}</div>
                </div>
            @endif
            @if($errors->any())
                <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 font-mono text-xs">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-[#1F2428] mt-24 pt-16 pb-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-2 gap-8 items-end">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Next Step</p>
                            <h2 class="mt-3 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">Ready to initialize your ComSci environment.</h2>
                            <p class="mt-3 text-sm text-gray-400 max-w-xl">Curated for BINUS University Computer Science Freshmen (Sem 1 - 3). Setup tools, claim perks, and learn from verified notes.</p>
                        </div>
                        <div class="flex flex-wrap gap-3 md:justify-end">
                            <a href="{{ route('curriculum.index') }}" class="bg-white text-black px-4 py-2.5 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Curriculum Setup +</a>
                            <a href="{{ route('notes.index') }}" class="border border-[#2A3036] text-gray-300 px-4 py-2.5 font-mono text-xs uppercase tracking-wider hover:border-white hover:text-white">Browse Notes -></a>
                            <a href="{{ route('perks.index') }}" class="border border-[#2A3036] text-gray-300 px-4 py-2.5 font-mono text-xs uppercase tracking-wider hover:border-white hover:text-white">Claim Student Perks -></a>
                        </div>
                    </div>
                    <div class="border-t border-[#1F2428] mt-12 pt-6 flex flex-col md:flex-row justify-between gap-3 font-mono text-xs text-gray-500">
                        <p>Ac 2026 HowToComSci // COMP6821001 Web Programming</p>
                        <p>Built with Precision // Dark Terminal Architecture</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>