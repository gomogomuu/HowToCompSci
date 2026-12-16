<x-public-layout>
    <x-slot name="title">Courses</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">01 // Curriculum</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">Semester 1-3 Courses</h1>
            <p class="mt-3 text-gray-400 max-w-2xl">Horizontal card slider untuk mata kuliah koding BINUS CS. Klik card untuk melihat gradebook dan setup tools.</p>
        </div>

        @include('partials.curriculum-slider', ['courses' => $courses, 'semester' => $semester ?? 'all', 'installedToolIds' => $installedToolIds ?? []])
    </div>
</x-public-layout>
