<x-public-layout>
    <x-slot name="title">Home</x-slot>

    {{-- Hero --}}
    <section class="border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7">
                    <div class="border border-zinc-800 bg-zinc-900 p-2 rounded-none max-w-md w-full">
                        <img src="{{ asset('images/hero-preview.png') }}" alt="HowToComSci Preview" class="w-full aspect-[4/3] object-cover object-top block">
                    </div>

                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">00 // INITIALIZATION</p>
                    <h1 class="text-5xl md:text-6xl font-extrabold uppercase tracking-tight text-white mb-5 leading-[0.95]">How To<br>ComSci</h1>
                    <p class="text-gray-400 text-base max-w-xl leading-relaxed mb-8">Langkah langkah menaklukan semester 1 hingga 3 di computer science untuk maba, Dan untuk kating tempat untuk membantu maba dan berbgai.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('curriculum.index') }}" class="bg-white text-black px-5 py-3 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Initialize Setup +</a>
                        <a href="{{ route('notes.index') }}" class="border border-zinc-800 text-white px-5 py-3 font-mono text-xs uppercase tracking-wider hover:border-white">Explore Notes Archive</a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="border border-[#1F2428] bg-[#0E1012]">
                        <div class="flex items-center justify-between px-4 py-2 border-b border-[#1F2428] bg-[#0B0D0F]">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500/70"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-yellow-500/70"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/70"></span>
                            </div>
                            <span class="font-mono text-[11px] text-gray-500 uppercase tracking-wider">TERMINAL // PENGANTAR.MD</span>
                        </div>
                        <div class="p-5 font-mono text-xs leading-6 text-gray-300 min-h-[280px]">
                            <p><span class="text-emerald-400">user@binus-cs</span>:<span class="text-gray-500">~</span>$ cat pengantar.txt</p>
                            <p class="mt-2 text-gray-300">Untuk Computer Science Binusian, semua jalan menuju kemenangan ada di sini—terutama buat para maba yang baru memulai perjalanan ngoding dari nol.</p>
                            <p class="mt-3 text-emerald-400">Untuk para ancestor, feel free buat membantu maba-maba ini dengan membagikan catatan kuliah, rangkuman UTS/UAS, dan tips bertahan hidup di jurusan.</p>
                            <p class="mt-3"><span class="text-emerald-400">user@binus-cs</span>:<span class="text-gray-500">~</span>$ <span class="animate-pulse">_</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Ticker --}}
    <div class="border-b border-zinc-800 bg-[#0B0D0F] py-3 overflow-x-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-mono text-xs uppercase tracking-widest text-gray-400 whitespace-nowrap">
                MINGW-W64 (C/C++ COMPILER) <span class="text-emerald-500 mx-2">//</span> VS CODE (IDE) <span class="text-emerald-500 mx-2">//</span> JAVA JDK 21 (OOP) <span class="text-emerald-500 mx-2">//</span> MYSQL / XAMPP (DATABASE) <span class="text-emerald-500 mx-2">//</span> DBEAVER (SQL CLIENT) <span class="text-emerald-500 mx-2">//</span> ECLIPSE IDE (JAVA IDE)
            </p>
        </div>
    </div>

    {{-- 01 Core Modules --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-b border-zinc-800">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">01 // System Architecture</p>
        <h2 class="mt-3 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">The Freshman Engineering Framework</h2>
        <p class="mt-3 text-gray-400 max-w-2xl">Empat modul inti untuk membantu mahasiswa CS BINUS melewati semester awal dengan setup yang benar dan sumber belajar yang terkurasi.</p>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $modules = [
                    ['no' => '01', 'label' => 'MODULE 01', 'tag' => 'SETUP', 'title' => 'Semester 1-3 Environment Setup', 'desc' => 'Checklist tools per mata kuliah, gradebook, detail teknis, dan command instalasi untuk Windows dan macOS.', 'link' => route('curriculum.index'), 'cta' => 'OPEN CURRICULUM'],
                    ['no' => '02', 'label' => 'MODULE 02', 'tag' => 'PERKS', 'title' => 'BINUS Student Developer Perks', 'desc' => 'Direktori benefit gratis seperti GitHub Student Pack, Notion Education, dan Kiro AI untuk mendukung workflow kuliah.', 'link' => route('perks.index'), 'cta' => 'VIEW PERKS'],
                    ['no' => '03', 'label' => 'MODULE 03', 'tag' => 'GUIDES', 'title' => 'Survival Pocket Guides', 'desc' => 'Panduan Git workflow, shortcut coding, OS & path hygiene, debugging, ergonomi VS Code, dan latihan LeetCode opsional.', 'link' => route('guides.index'), 'cta' => 'READ GUIDES'],
                    ['no' => '04', 'label' => 'MODULE 04', 'tag' => 'NOTES', 'title' => 'Verified UTS/UAS Notes Thread', 'desc' => 'Arsip catatan Notion/Google Drive dari komunitas dengan upvote, leaderboard reputasi, dan verifikasi aslab/admin.', 'link' => route('notes.index'), 'cta' => 'BROWSE NOTES'],
                ];
            @endphp

            @foreach($modules as $m)
                <a href="{{ $m['link'] }}" class="border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition flex flex-col justify-between">
                    <div>
                        <div class="font-mono text-xs flex items-center justify-between gap-3">
                            <span class="text-zinc-500 uppercase tracking-wider">{{ $m['label'] }}</span>
                            <span class="text-emerald-400 uppercase tracking-wider">{{ $m['tag'] }}</span>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2">{{ $m['title'] }}</h3>
                        <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $m['desc'] }}</p>
                    </div>
                    <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between text-xs font-mono">
                        <span class="text-zinc-400">&nearr; {{ $m['cta'] }}</span>
                        <span class="text-zinc-600">{{ $m['no'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 02 Featured Notes / Contributors --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">02 // Knowledge Ledger</p>
                <h2 class="mt-3 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">Top Contributors & Featured Notes</h2>
            </div>
            <a href="{{ route('notes.index') }}" class="font-mono text-xs uppercase tracking-wider text-gray-400 hover:text-white">View all notes -></a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition">
                <div class="font-mono text-xs flex items-center justify-between gap-3">
                    <span class="text-zinc-500 uppercase tracking-wider">LIVE LEDGER</span>
                    <span class="text-emerald-400 uppercase tracking-wider">REPUTATION</span>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2 mb-4">Top Note Contributors</h3>
                <div class="divide-y divide-zinc-800">
                    @forelse($topContributors as $index => $contributor)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="font-mono text-xs text-gray-500 w-8">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="min-w-0">
                                    <p class="text-sm text-white truncate">{{ $contributor->name }}</p>
                                    <p class="font-mono text-[11px] text-gray-500 uppercase">{{ $contributor->tier_badge }}</p>
                                </div>
                            </div>
                            <span class="font-mono text-xs text-emerald-400 shrink-0">{{ $contributor->reputation_points }} PTS</span>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-500">Belum ada kontributor.</p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($featuredNotes as $note)
                    <article class="border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition flex flex-col justify-between">
                        <div>
                            <div class="font-mono text-xs flex items-center justify-between gap-3">
                                <span class="text-zinc-500 uppercase tracking-wider">{{ $note->exam_period }}</span>
                                <span class="text-emerald-400 uppercase tracking-wider">{{ strtoupper($note->platform) }} // {{ $note->course->code }}</span>
                            </div>
                            <h3 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2">{{ $note->title }}</h3>
                            <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ \Illuminate\Support\Str::limit($note->description ?? 'Catatan komunitas untuk persiapan ujian.', 110) }}</p>
                            <div class="mt-4">
                                <span class="font-mono text-[11px] uppercase tracking-wider px-2.5 py-1 bg-[#080808] border border-zinc-800 text-gray-300">[ {{ $note->author->tier_badge }} ]</span>
                            </div>
                        </div>
                        <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between text-xs font-mono">
                            <a href="{{ $note->external_url }}" target="_blank" rel="noopener" class="text-zinc-400 hover:text-emerald-400 uppercase tracking-wider">&nearr; OPEN REPOSITORY</a>
                            <span class="text-emerald-400">&bull; {{ $note->upvotes_count }} UPVOTES</span>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 border border-zinc-800 bg-[#0d0d0d] p-8 text-center">
                        <p class="font-mono text-xs uppercase tracking-wider text-gray-500">No notes available yet. Be the first contributor.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-public-layout>
