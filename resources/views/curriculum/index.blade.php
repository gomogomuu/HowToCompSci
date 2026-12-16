<x-public-layout>
    <x-slot name="title">Curriculum & Setup</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">01 // Environment Provisioning</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">Curriculum &amp; Setup Tools</h1>
            <p class="mt-3 text-gray-400 max-w-2xl">Pilih mata kuliah, lihat gradebook, lalu install tool wajib. Gunakan filter semester dan geser card secara horizontal.</p>
        </div>

        @include('partials.curriculum-slider', ['courses' => $courses, 'semester' => $semester ?? 'all', 'installedToolIds' => $installedToolIds ?? []])
    </div>
</x-public-layout>
