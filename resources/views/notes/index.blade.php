<x-public-layout>
    <x-slot name="title">Notes Thread</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
        x-data="{
            openSubmit: {{ $errors->any() ? 'true' : 'false' }},
            filterSem: '{{ (string) ($semester ?? '') }}',
            filterCourse: '{{ (string) request('course_id', '') }}',
            submitSem: '{{ old('semester', '') }}',
            submitCourse: '{{ old('course_id', '') }}',
            courses: @js($courses->map(fn ($c) => [
                'id' => $c->id,
                'semester' => (string) $c->semester,
                'label' => $c->code.' - '.$c->name,
            ])->values())
        }">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-8">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">04 // Crowd-Sourced Knowledge Base</p>
                <h1 class="mt-3 text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">UTS & UAS Notes Repository</h1>
                <p class="mt-3 text-gray-400 max-w-2xl">Bagikan link catatan Notion/Google Drive. Upvote yang membantu, dan biarkan aslab/admin memverifikasi kualitasnya.</p>
            </div>
            @auth
                <button type="button" @click="openSubmit = !openSubmit" class="bg-white text-black px-4 py-2.5 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">
                    <span x-text="openSubmit ? 'Close Form' : '+ Submit Note Link'"></span>
                </button>
            @else
                <a href="{{ route('login') }}" class="bg-white text-black px-4 py-2.5 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Login to Submit</a>
            @endauth
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-6">
                <div class="border border-zinc-800 bg-[#0d0d0d] p-5 rounded-none">
                    <form method="GET" action="{{ route('notes.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-3">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Semester</label>
                            <select name="semester" x-model="filterSem" @change="filterCourse = ''; $el.form.submit()" class="w-full h-[42px] bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none">
                                <option value="">ALL SEMESTERS</option>
                                @foreach($semesters as $s)
                                    <option value="{{ $s }}" @selected($semester === $s)>SEMESTER {{ str_pad((string) $s, 2, '0', STR_PAD_LEFT) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Course</label>
                            <select name="course_id" x-model="filterCourse" class="w-full h-[42px] bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none">
                                <option value="">ALL COURSES</option>
                                @foreach($filterCourses as $course)
                                    <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} - {{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Exam Period</label>
                            <select name="exam_period" class="w-full h-[42px] bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none">
                                <option value="">ALL</option>
                                @foreach(['UTS','UAS','QUIZ','GENERAL'] as $period)
                                    <option value="{{ $period }}" @selected(request('exam_period') == $period)>{{ $period }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3 flex items-center gap-2">
                            <button type="submit" class="flex-1 h-[42px] flex items-center justify-center bg-white text-black px-3 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Filter</button>
                            <a href="{{ route('notes.index') }}" class="flex-1 h-[42px] flex items-center justify-center border border-zinc-800 text-zinc-300 px-3 font-mono text-xs uppercase tracking-wider hover:border-white">Reset</a>
                        </div>
                    </form>
                </div>

                @auth
                    <div x-show="openSubmit" x-cloak class="border border-zinc-800 bg-[#0d0d0d] p-6 rounded-none">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Submit Note Link</p>
                        <p class="mt-2 text-sm text-zinc-400">Hanya menerima URL dari domain Notion atau Google Drive.</p>
                        <form method="POST" action="{{ route('notes.store') }}" class="mt-4 grid sm:grid-cols-2 gap-3">
                            @csrf
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Semester</label>
                                <select x-model="submitSem" @change="submitCourse = ''" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none" required>
                                    <option value="" disabled>SELECT SEMESTER</option>
                                    @foreach($semesters as $s)
                                        <option value="{{ $s }}" @selected(old('semester') == $s)>SEMESTER {{ str_pad((string) $s, 2, '0', STR_PAD_LEFT) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Course</label>
                                <select name="course_id" x-model="submitCourse" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none" required>
                                    <option value="" disabled selected>SELECT COURSE</option>
                                    <template x-for="course in courses.filter(c => !submitSem || c.semester === submitSem)" :key="course.id">
                                        <option :value="course.id" x-text="course.label"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Title</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none placeholder:text-zinc-600" placeholder="Contoh: Rangkuman UAS Pointer C" required>
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Exam Period</label>
                                <select name="exam_period" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none" required>
                                    @foreach(['UTS','UAS','QUIZ','GENERAL'] as $period)
                                        <option value="{{ $period }}" @selected(old('exam_period') == $period)>{{ $period }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Platform</label>
                                <select name="platform" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none" required>
                                    <option value="notion" @selected(old('platform') == 'notion')>NOTION</option>
                                    <option value="gdrive" @selected(old('platform') == 'gdrive')>GOOGLE DRIVE</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">URL</label>
                                <input type="url" name="external_url" value="{{ old('external_url') }}" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none placeholder:text-zinc-600" placeholder="https://notion.so/..." required>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Description (optional)</label>
                                <textarea name="description" rows="3" class="w-full bg-[#080808] border-zinc-800 text-zinc-200 font-mono text-xs focus:border-emerald-500 focus:ring-emerald-500 rounded-none placeholder:text-zinc-600" placeholder="Isi singkat catatan...">{{ old('description') }}</textarea>
                            </div>
                            <div class="sm:col-span-2 flex justify-end">
                                <button type="submit" class="bg-white text-black px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Publish Note</button>
                            </div>
                        </form>
                    </div>
                @endauth

                <div class="space-y-4">
                    @forelse($notes as $note)
                        <article class="border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition flex flex-col justify-between">
                            <div>
                                <div class="font-mono text-xs flex flex-wrap items-center justify-between gap-3">
                                    <span class="text-zinc-500 uppercase tracking-wider">{{ $note->course_label }} // {{ $note->exam_period }}</span>
                                    <span class="flex flex-wrap items-center gap-2">
                                        @if($note->is_pinned)
                                            <span class="text-amber-300 uppercase tracking-wider">★ PINNED // SEMESTER {{ str_pad((string) ($note->semester ?? ''), 2, '0', STR_PAD_LEFT) }}</span>
                                        @endif
                                        <span class="{{ $note->platform === 'notion' ? 'text-emerald-400' : 'text-blue-300' }} uppercase tracking-wider">{{ $note->platform === 'notion' ? 'NOTION' : 'GDRIVE' }}</span>
                                    </span>
                                </div>
                                <h2 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2">{{ $note->title }}</h2>
                                @if($note->description)
                                    <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $note->description }}</p>
                                @endif
                                <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[11px] text-zinc-500 uppercase tracking-wider">
                                    <span>UPLOADED BY <span class="text-zinc-300">{{ $note->author->name }}</span></span>
                                    <span class="text-zinc-600">//</span>
                                    <span class="text-zinc-300">[ {{ $note->author->tier_badge }} ]</span>
                                    <span class="text-zinc-600">//</span>
                                    <span>{{ $note->created_at->format('d M Y') }}</span>
                                </div>
                            </div>

                            <div class="border-t border-zinc-800 pt-4 mt-6 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ $note->external_url }}" target="_blank" rel="noopener" class="text-zinc-400 hover:text-emerald-400 uppercase tracking-wider">&nearr; OPEN EXTERNAL NOTE</a>
                                    @auth
                                        @if((auth()->user()->role === 'aslab' || auth()->user()->role === 'admin') && !$note->is_verified)
                                            <form method="POST" action="{{ route('notes.verify', $note) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="border border-emerald-500/50 text-emerald-400 px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider hover:bg-emerald-500/10">Verify (+50 PTS)</button>
                                            </form>
                                        @endif
                                        @if(auth()->id() === $note->user_id || auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Hapus catatan ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="border border-red-500/30 text-red-400 px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider hover:bg-red-500/10">Delete</button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>

                                <div>
                                    @auth
                                        <form method="POST" action="{{ route('notes.upvote', $note) }}">
                                            @csrf
                                            <button type="submit" @disabled(auth()->id() === $note->user_id)
                                                class="px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider border {{ in_array($note->id, $upvotedNoteIds) ? 'border-emerald-500 text-emerald-400 bg-emerald-500/10' : 'border-zinc-800 text-zinc-300 hover:border-white hover:text-white' }} disabled:opacity-40 disabled:cursor-not-allowed"
                                                title="{{ auth()->id() === $note->user_id ? 'Tidak bisa upvote catatan sendiri' : 'Upvote' }}">
                                                ▲ UPVOTE ({{ $note->upvotes_count }})
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="inline-block px-3 py-1.5 font-mono text-[11px] uppercase tracking-wider border border-zinc-800 text-zinc-300 hover:border-white">▲ UPVOTE ({{ $note->upvotes_count }})</a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="border border-zinc-800 bg-[#0d0d0d] p-10 text-center rounded-none">
                            <p class="font-mono text-xs uppercase tracking-wider text-zinc-500">No notes found for this filter.</p>
                        </div>
                    @endforelse
                </div>

                <div class="text-gray-400">{{ $notes->links() }}</div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="border border-zinc-800 bg-[#0d0d0d] p-6 rounded-none sticky top-20">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">LIVE LEDGER // REPUTATION</p>
                    <h2 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2 mb-4">Top Note Contributors</h2>
                    <div class="divide-y divide-zinc-800">
                        @forelse($leaderboard as $i => $user)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="font-mono text-xs text-zinc-500 w-8">#{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="min-w-0">
                                        <p class="text-sm text-white truncate">{{ $user->name }}</p>
                                        <p class="font-mono text-[11px] text-zinc-500 uppercase">{{ $user->tier_badge }}</p>
                                    </div>
                                </div>
                                <span class="font-mono text-xs text-emerald-400 shrink-0">{{ $user->reputation_points }} PTS</span>
                            </div>
                        @empty
                            <p class="py-4 text-sm text-gray-500">Belum ada data.</p>
                        @endforelse
                    </div>

                    <div class="mt-5 border-t border-zinc-800 pt-4">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-2">Reputation Rules</p>
                        <ul class="space-y-1 text-xs text-zinc-400">
                            <li><span class="text-emerald-400 font-mono">+10</span> poin saat catatanmu di-upvote</li>
                            <li><span class="text-emerald-400 font-mono">+50</span> poin saat catatan diverifikasi aslab/admin</li>
                            <li><span class="text-zinc-500 font-mono">NO</span> self-upvote</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
