<x-public-layout>
    <x-slot name="title">Pocket Guides</x-slot>

    @php
        $categoryMeta = [
            'github' => ['label' => 'Github Workflow', 'desc' => 'Dasar version control dan kolaborasi tugas.'],
            'shortcuts' => ['label' => 'Shortcut Penting untuk Coding', 'desc' => 'Navigasi, seleksi, editing, dan debugging yang bikin ngoding lebih cepat.'],
            'os_hygiene' => ['label' => 'OS & Path Hygiene', 'desc' => 'Hindari error environment dan path yang sering kena maba.'],
            'debugging' => ['label' => 'Proper Debugging', 'desc' => 'Lacak bug dengan breakpoint, bukan spam printf.'],
            'vscode' => ['label' => 'VS Code Ergonomics', 'desc' => 'Ekstensi QoL untuk koding rapi dan minim typo.'],
            'leetcode' => ['label' => 'LeetCode Mental Test', 'desc' => 'Latihan problem solving opsional di luar SOCS.'],
        ];
        $categories = collect($categoryMeta)->filter(fn ($meta, $key) => $guides->has($key));
        $active = request('category');
        if (!$active || !$categories->has($active)) {
            $active = $categories->keys()->first() ?? 'github';
        }
        $activeGuides = $guides->get($active, collect());
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">03 // Survival Specifications</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">Pocket Guides</h1>
            <p class="mt-3 text-gray-400 max-w-2xl">Bacaan cepat untuk mencegah kesalahan teknis umum dan membangun workflow yang rapi sejak semester awal.</p>
        </div>

        <div class="grid lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4 space-y-4">
                @foreach($categories as $key => $meta)
                    @php
                        $no = str_pad($loop->iteration, 2, '0', STR_PAD_LEFT);
                        $count = $guides->get($key, collect())->count();
                        $isActive = $active === $key;
                    @endphp
                    <a href="{{ route('guides.index', ['category' => $key]) }}"
                       class="block border p-6 rounded-none transition flex flex-col justify-between {{ $isActive ? 'border-emerald-500 bg-[#0d0d0d]' : 'border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60' }}">
                        <div>
                            <div class="font-mono text-xs flex items-center justify-between gap-3">
                                <span class="{{ $isActive ? 'text-emerald-400' : 'text-zinc-500' }} uppercase tracking-wider">{{ $no }} // {{ $meta['label'] }}</span>
                                <span class="text-zinc-600 uppercase tracking-wider">{{ str_pad($count, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $meta['desc'] }}</p>
                        </div>
                        <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between text-xs font-mono">
                            <span class="{{ $isActive ? 'text-emerald-400' : 'text-zinc-400' }} uppercase tracking-wider">{{ $isActive ? 'ACTIVE CATEGORY' : 'OPEN CATEGORY' }}</span>
                            <span class="text-zinc-600">{{ $no }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="lg:col-span-8 space-y-4">
                <div class="border border-zinc-800 bg-[#0d0d0d] p-6 flex items-center justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">ACTIVE CATEGORY</p>
                        <p class="mt-2 text-lg md:text-xl font-bold uppercase tracking-tight text-white">{{ $categoryMeta[$active]['label'] }}</p>
                    </div>
                    <p class="font-mono text-xs text-zinc-500 uppercase tracking-wider">{{ $activeGuides->count() }} GUIDE(S)</p>
                </div>

                @forelse($activeGuides as $guide)
                    <article class="border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition flex flex-col justify-between">
                        <div>
                            <div class="font-mono text-xs flex items-center justify-between gap-3">
                                <span class="text-zinc-500 uppercase tracking-wider">{{ $guide->reading_time }} MIN READ</span>
                                @if($guide->is_optional)
                                    <span class="text-amber-400 uppercase tracking-wider">OPTIONAL CHALLENGE</span>
                                @else
                                    <span class="text-emerald-400 uppercase tracking-wider">{{ strtoupper($categoryMeta[$active]['label']) }}</span>
                                @endif
                            </div>
                            <h2 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2">{{ $guide->title }}</h2>
                            <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $guide->summary }}</p>
                        </div>
                        <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between text-xs font-mono">
                            <a href="{{ route('guides.show', $guide) }}" class="text-zinc-400 hover:text-emerald-400 uppercase tracking-wider">&nearr; READ SPECIFICATION</a>
                            <span class="text-zinc-600">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </article>
                @empty
                    <div class="border border-zinc-800 bg-[#0d0d0d] p-8 text-center font-mono text-xs uppercase tracking-wider text-zinc-500">No guides in this category.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-public-layout>
