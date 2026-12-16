<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">User Console // Dashboard</p>
                <h2 class="mt-2 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">Environment Control Panel</h2>
                <p class="mt-2 text-sm text-gray-400">Logged in as <span class="text-white font-mono">{{ $user->name }}</span> — track setup progress and contribution status.</p>
            </div>
            <div class="font-mono text-xs text-gray-400 border border-[#1F2428] bg-[#0E1012] px-3 py-2">
                ROLE: <span class="text-emerald-400 uppercase">{{ $user->role }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Telemetry cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-gray-500">Environment Readiness</p>
                    <div class="mt-3 flex items-end justify-between gap-4">
                        <p class="text-4xl font-extrabold text-white">{{ $progressPercent }}%</p>
                        <p class="font-mono text-xs text-emerald-400">{{ count($installedToolIds) }}/{{ $courses->flatMap->tools->unique('id')->count() }} TOOLS</p>
                    </div>
                    <div class="mt-4 h-2 bg-[#1A1F24] w-full">
                        <div class="h-2 bg-emerald-500" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <p class="mt-3 text-xs text-gray-500">Tandai tool yang sudah ter-install dari checklist di bawah.</p>
                </div>
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-gray-500">Claimed Student Perks</p>
                    <p class="mt-3 text-4xl font-extrabold text-white">{{ $claimedPerksCount }} <span class="text-xl text-gray-500 font-mono">/ {{ $totalPerksCount }}</span></p>
                    <p class="mt-4 text-xs text-gray-500">Benefit mahasiswa yang sudah kamu klaim.</p>
                    <a href="{{ route('perks.index') }}" class="inline-block mt-4 font-mono text-xs uppercase tracking-wider text-emerald-400 hover:text-emerald-300">Open Perks Hub -></a>
                </div>
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-gray-500">Reputation & Tier</p>
                    <p class="mt-3 text-4xl font-extrabold text-white">{{ $user->reputation_points }} <span class="text-xl text-emerald-400 font-mono">PTS</span></p>
                    <div class="mt-4">
                        <span class="font-mono text-[11px] uppercase tracking-wider px-2.5 py-1 bg-emerald-500/10 border border-emerald-500/40 text-emerald-400">[ {{ $user->tier_badge }} ]</span>
                    </div>
                    <p class="mt-3 text-xs text-gray-500">Dapat poin dari upvote dan verifikasi catatan.</p>
                </div>
            </div>

            {{-- Setup checklist --}}
            <div class="border border-[#1F2428] bg-[#0E1012]">
                <div class="px-6 py-5 border-b border-[#1F2428] flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">01 // Setup Checklist</p>
                        <h3 class="mt-2 text-xl font-bold uppercase tracking-wide text-white">Semester Tool Installation</h3>
                    </div>
                    <a href="{{ route('curriculum.index') }}" class="font-mono text-xs uppercase tracking-wider text-gray-400 hover:text-white">Full curriculum view -></a>
                </div>
                <div class="p-6 space-y-8">
                    @foreach($courses->groupBy('semester') as $semester => $semesterCourses)
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <p class="font-mono text-xs uppercase tracking-wider text-gray-400">Semester 0{{ $semester }}</p>
                                <a href="{{ route('curriculum.index', ['semester' => $semester]) }}" class="font-mono text-[11px] uppercase tracking-wider text-emerald-400 hover:text-emerald-300">Download script -></a>
                            </div>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($semesterCourses as $course)
                                    <div class="border border-[#1F2428] bg-[#0B0D0F] p-4">
                                        <p class="font-mono text-[11px] text-emerald-400 uppercase tracking-wider">{{ $course->code }}</p>
                                        <p class="mt-1 font-semibold text-white">{{ $course->name }}</p>
                                        <div class="mt-3 space-y-2">
                                            @forelse($course->tools as $tool)
                                                <form method="POST" action="{{ route('tools.toggle', $tool) }}" class="flex items-center justify-between gap-3 border border-[#1A1F24] bg-[#08090A] px-3 py-2">
                                                    @csrf
                                                    <div class="min-w-0">
                                                        <p class="text-sm text-gray-200 truncate">{{ $tool->name }}</p>
                                                        <p class="font-mono text-[11px] text-gray-500">{{ $tool->recommended_version }}</p>
                                                    </div>
                                                    <button type="submit" class="shrink-0 font-mono text-[11px] uppercase tracking-wider px-2.5 py-1.5 border {{ in_array($tool->id, $installedToolIds) ? 'bg-emerald-500/15 border-emerald-500/60 text-emerald-400' : 'border-[#2A3036] text-gray-400 hover:border-white hover:text-white' }}">
                                                        {{ in_array($tool->id, $installedToolIds) ? '✓ Installed' : 'Mark Installed' }}
                                                    </button>
                                                </form>
                                            @empty
                                                <p class="text-xs text-gray-500 font-mono">No tools mapped.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                {{-- My notes --}}
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">02 // My Contributions</p>
                            <h3 class="mt-2 text-lg font-bold uppercase text-white">Uploaded Notes</h3>
                        </div>
                        <a href="{{ route('notes.index') }}" class="font-mono text-xs uppercase tracking-wider text-gray-400 hover:text-white">Open thread -></a>
                    </div>
                    <div class="space-y-3">
                        @forelse($myNotes as $note)
                            <div class="border border-[#1F2428] bg-[#0B0D0F] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $note->title }}</p>
                                        <p class="mt-1 font-mono text-[11px] text-gray-500 uppercase">{{ $note->course->code }} // {{ $note->exam_period }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="font-mono text-xs text-emerald-400">▲ {{ $note->upvotes_count }}</p>
                                        <p class="mt-1 font-mono text-[11px] {{ $note->is_verified ? 'text-emerald-400' : 'text-gray-500' }}">{{ $note->is_verified ? 'VERIFIED' : 'PENDING' }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="border border-[#1F2428] bg-[#0B0D0F] p-5">
                                <p class="text-sm text-gray-400">Kamu belum membagikan catatan.</p>
                                <a href="{{ route('notes.index') }}" class="inline-block mt-3 font-mono text-xs uppercase tracking-wider text-emerald-400 hover:text-emerald-300">Submit first note -></a>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Guides --}}
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">03 // Quick Reference</p>
                            <h3 class="mt-2 text-lg font-bold uppercase text-white">Pocket Guides</h3>
                        </div>
                        <a href="{{ route('guides.index') }}" class="font-mono text-xs uppercase tracking-wider text-gray-400 hover:text-white">All guides -></a>
                    </div>
                    <div class="space-y-3">
                        @foreach($guides as $guide)
                            <a href="{{ route('guides.show', $guide) }}" class="block border border-[#1F2428] bg-[#0B0D0F] p-4 hover:border-[#2F373E] hover:bg-[#111416] transition">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="text-sm font-semibold text-white">{{ $guide->title }}</p>
                                    <span class="font-mono text-[11px] text-gray-500 shrink-0">{{ $guide->reading_time }}</span>
                                </div>
                                <p class="mt-2 text-xs text-gray-400 leading-relaxed">{{ $guide->summary }}</p>
                                <div class="mt-3 flex items-center gap-2">
                                    <span class="font-mono text-[11px] uppercase tracking-wider text-emerald-400">{{ str_replace('_', ' ', $guide->category) }}</span>
                                    @if($guide->is_optional)
                                        <span class="font-mono text-[11px] px-2 py-0.5 border border-amber-500/40 text-amber-400">OPTIONAL</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>