<div x-data="{
    sem: @js((string)($semester ?? 'all')),
    courses: @js($courses->map(fn($c, $i) => [
        'id' => $c->id,
        'no' => str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT),
        'code' => $c->code,
        'name' => $c->name,
        'semester' => $c->semester,
        'scu' => $c->scu ?? 4,
        'class_type' => $c->class_type ?? 'LEC + LAB',
        'language' => $c->language,
        'ide' => $c->ide,
        'extensions' => $c->extensions ?? [],
        'libraries' => $c->libraries ?? [],
        'syllabus_topics' => $c->syllabus_topics ?? [],
        'description' => $c->description,
        'gradebook' => $c->gradebook ?? [],
        'tools' => $c->tools->map(fn($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'category' => strtoupper($t->category),
            'recommended_version' => $t->recommended_version,
            'win_install_cmd' => $t->win_install_cmd,
            'mac_install_cmd' => $t->mac_install_cmd,
            'official_url' => $t->official_url,
            'installed' => in_array($t->id, $installedToolIds ?? []),
        ])->values(),
    ])->values()),
    selected: null,
    copied: null,
    get filtered() { return this.sem === 'all' ? this.courses : this.courses.filter(c => String(c.semester) === String(this.sem)); },
    isPython(course) { return course && course.language ? /python/i.test(course.language) : false; },
    pipCommand(course) { return course && course.libraries ? 'pip install ' + course.libraries.filter(l => !/\s/.test(l)).join(' ') : ''; },
    requirementBadge(type) {
        return type === 'LEC' ? 'bg-sky-500/10 border-sky-500/40 text-sky-300'
            : type === 'LAB' ? 'bg-amber-500/10 border-amber-500/40 text-amber-300'
            : 'bg-emerald-500/10 border-emerald-500/40 text-emerald-300';
    },
    scroll(dir) { const el = this.$refs.track; if(!el) return; el.scrollBy({ left: dir * (el.clientWidth + 24), behavior: 'smooth' }); },
    open(course) { this.selected = course; document.body.classList.add('overflow-y-hidden'); },
    close() { this.selected = null; document.body.classList.remove('overflow-y-hidden'); },
    async copy(text, key) { if(!text) return; try { await navigator.clipboard.writeText(text); this.copied = key; setTimeout(() => { if(this.copied === key) this.copied = null; }, 1200); } catch(e) {} }
}" @keydown.escape.window="close()" class="relative">

    {{-- Filter + slider controls --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div class="flex flex-wrap gap-2">
            @foreach(['all' => 'ALL', '1' => 'SEMESTER 01', '2' => 'SEMESTER 02', '3' => 'SEMESTER 03'] as $val => $label)
                <button type="button" @click="sem='{{ $val }}'; if ($refs.track) $refs.track.scrollLeft = 0"
                    :class="sem === '{{ $val }}' ? 'bg-white text-black border-white font-bold' : 'border-zinc-800 text-zinc-400 hover:text-white hover:border-zinc-600'"
                    class="px-4 py-2 font-mono text-xs uppercase tracking-wider border transition">{{ $label }}</button>
            @endforeach
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="scroll(-1)" class="w-10 h-10 border border-zinc-800 bg-[#0d0d0d] text-zinc-300 font-mono text-sm hover:border-emerald-500/60 hover:text-emerald-400 transition" aria-label="Scroll left">&larr;</button>
            <button type="button" @click="scroll(1)" class="w-10 h-10 border border-zinc-800 bg-[#0d0d0d] text-zinc-300 font-mono text-sm hover:border-emerald-500/60 hover:text-emerald-400 transition" aria-label="Scroll right">&rarr;</button>
        </div>
    </div>

    {{-- Horizontal slider --}}
    <div x-ref="track" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
        <template x-for="(course, idx) in filtered" :key="course.id">
            <article @click="open(course)" class="w-full md:w-[calc((100%_-_3rem)/3)] shrink-0 snap-start border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 flex flex-col justify-between cursor-pointer transition">
                <div>
                    <div class="flex items-start justify-between gap-3 font-mono text-xs">
                        <span class="text-zinc-500 uppercase tracking-wider">
                            <span x-text="'SEMESTER 0' + course.semester"></span> <span>&bull;</span> <span x-text="course.scu + ' SCU'"></span>
                        </span>
                        <span class="flex items-center gap-2 shrink-0">
                            <span class="border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider" :class="requirementBadge(course.class_type)" x-text="course.class_type"></span>
                            <span class="text-emerald-400" x-text="course.code"></span>
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-white mt-2 uppercase tracking-wide" x-text="course.name"></h3>
                    <p class="text-sm text-zinc-400 leading-relaxed mt-3" x-text="course.description"></p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <template x-for="tool in course.tools" :key="tool.id">
                            <span class="border border-zinc-800 px-2.5 py-1 text-xs font-mono text-zinc-300" x-text="tool.name"></span>
                        </template>
                        <span x-show="!course.tools || course.tools.length === 0" class="border border-zinc-800 px-2.5 py-1 text-xs font-mono text-zinc-500">NO SETUP REQUIRED</span>
                    </div>
                </div>
                <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between text-xs font-mono">
                    <span class="text-zinc-400 hover:text-emerald-400 transition">&nearr; CLICK TO VIEW GRADEBOOK &amp; SETUP</span>
                    <span class="text-zinc-600" x-text="String(idx + 1).padStart(2,'0')"></span>
                </div>
            </article>
        </template>
        <div x-show="filtered.length === 0" class="min-w-full border border-zinc-800 bg-[#0d0d0d] p-8 text-center font-mono text-xs text-zinc-500 uppercase tracking-wider">
            No courses for this semester.
        </div>
    </div>

    {{-- Detail Modal --}}
    <div x-show="selected" x-cloak class="fixed inset-0 z-[80]" aria-modal="true" role="dialog">
        <div class="absolute inset-0 bg-black/85 backdrop-blur-sm" @click="close()"></div>
        <div class="relative min-h-full flex items-start md:items-center justify-center p-4 md:p-8">
            <div x-show="selected" x-transition @click.outside="close()" class="max-w-3xl w-full max-h-[90vh] overflow-y-auto border border-zinc-800 bg-[#0a0a0a] p-6 md:p-8 rounded-none">

                {{-- Header --}}
                <div class="flex items-start justify-between gap-4 border-b border-zinc-800 pb-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 font-mono text-xs uppercase tracking-[0.2em]">
                            <span class="text-emerald-400" x-text="selected?.code"></span>
                            <span class="text-zinc-600">//</span>
                            <span class="text-zinc-400" x-text="'SEMESTER 0' + (selected?.semester ?? '')"></span>
                            <span class="text-zinc-600">//</span>
                            <span class="text-zinc-400" x-text="(selected?.scu ?? '') + ' SCU'"></span>
                            <span class="border px-2 py-0.5 text-[10px] font-bold" :class="requirementBadge(selected?.class_type)" x-text="selected?.class_type"></span>
                        </div>
                        <h2 class="mt-3 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white" x-text="selected?.name"></h2>
                        <p class="mt-3 text-sm text-zinc-400 leading-relaxed" x-text="selected?.description"></p>
                    </div>
                    <button type="button" @click="close()" class="shrink-0 border border-zinc-700 px-3 py-2 font-mono text-xs text-zinc-300 hover:border-white hover:text-white">[ESC / X]</button>
                </div>

                {{-- BOX 1: Gradebook --}}
                <div class="border border-zinc-800 bg-[#111111] p-5 mt-6">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">GRADEBOOK // BOBOT PENILAIAN</p>
                        <p class="font-mono text-[11px] text-zinc-500">TOTAL 100%</p>
                    </div>
                    <div class="divide-y divide-zinc-800 border border-zinc-800 bg-[#0b0b0b]">
                        <template x-for="(item, i) in (selected?.gradebook || [])" :key="i">
                            <div class="flex items-center justify-between gap-4 px-4 py-2.5 font-mono text-xs">
                                <span class="text-zinc-300 uppercase tracking-wider" x-text="item.component"></span>
                                <span class="text-emerald-400 shrink-0" x-text="item.weight"></span>
                            </div>
                        </template>
                        <div x-show="!selected?.gradebook || selected.gradebook.length === 0" class="px-4 py-3 font-mono text-xs text-zinc-500">Gradebook data belum tersedia.</div>
                    </div>
                </div>

                {{-- BOX 2: Course overview / syllabus --}}
                <div class="border border-zinc-800 bg-[#111111] p-5 mt-4">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">COURSE OVERVIEW // TOPIK PEMBAHASAN</p>

                    <div x-show="!selected?.tools || selected.tools.length === 0" class="mb-4 border border-amber-500/40 bg-amber-500/10 px-4 py-3 font-mono text-[11px] uppercase tracking-wider text-amber-300 leading-relaxed">
                        NO SOFTWARE INSTALLATION REQUIRED &mdash; Mata kuliah ini berfokus pada konsep &amp; analisis teoritis.
                    </div>

                    <ul class="divide-y divide-zinc-800 border border-zinc-800 bg-[#0b0b0b]">
                        <template x-for="(topic, i) in (selected?.syllabus_topics || [])" :key="i">
                            <li class="flex items-start gap-3 px-4 py-2.5 font-mono text-xs text-zinc-300">
                                <span class="text-emerald-400 shrink-0" x-text="String(i + 1).padStart(2, '0')"></span>
                                <span class="leading-relaxed" x-text="topic"></span>
                            </li>
                        </template>
                        <li x-show="!selected?.syllabus_topics || selected.syllabus_topics.length === 0" class="px-4 py-3 font-mono text-xs text-zinc-500">Topik pembelajaran belum tersedia.</li>
                    </ul>
                </div>

                {{-- BOX 3: Technical environment --}}
                <div x-show="selected && (selected.language || selected.ide || (selected.extensions && selected.extensions.length) || (selected.libraries && selected.libraries.length) || (selected.tools && selected.tools.length))" class="border border-zinc-800 bg-[#111111] p-5 mt-4">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">TECHNICAL ENVIRONMENT // IDE, EXTENSIONS &amp; LIBRARIES</p>

                    {{-- Language & IDE --}}
                    <div class="grid sm:grid-cols-2 gap-3 mb-4">
                        <div class="border border-zinc-800 bg-[#0b0b0b] p-4">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Language</p>
                            <p class="font-mono text-sm text-emerald-400" x-text="selected?.language || '-'"></p>
                        </div>
                        <div class="border border-zinc-800 bg-[#0b0b0b] p-4">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">Primary IDE</p>
                            <p class="font-mono text-sm text-emerald-400" x-text="selected?.ide || '-'"></p>
                        </div>
                    </div>

                    {{-- Extensions --}}
                    <div x-show="selected?.extensions && selected.extensions.length" class="mb-4">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-2">VS Code Extensions</p>
                        <div class="space-y-2">
                            <template x-for="(ext, i) in (selected?.extensions || [])" :key="'ext-' + i">
                                <div class="border border-zinc-800 bg-[#060606]">
                                    <div class="flex items-center justify-between gap-3 px-3 py-2 border-b border-zinc-800">
                                        <span class="font-mono text-xs text-zinc-200" x-text="ext.name"></span>
                                        <button type="button" @click="copy('code --install-extension ' + ext.id, 'ext-' + i)" class="font-mono text-[10px] uppercase tracking-wider text-zinc-400 hover:text-white border border-zinc-700 px-2 py-0.5">
                                            <span x-text="copied === ('ext-' + i) ? 'COPIED' : 'COPY'"></span>
                                        </button>
                                    </div>
                                    <div class="p-2.5 font-mono text-[11px] text-emerald-400 whitespace-pre-wrap break-all">
                                        <span class="text-zinc-500">$ </span><span x-text="'code --install-extension ' + ext.id"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Libraries --}}
                    <div x-show="selected?.libraries && selected.libraries.length" class="mb-4">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-2">Libraries / Packages</p>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="(lib, i) in (selected?.libraries || [])" :key="'lib-' + i">
                                <span class="border border-zinc-800 px-2.5 py-1 text-xs font-mono text-zinc-300" x-text="lib"></span>
                            </template>
                        </div>
                        <div x-show="isPython(selected)" class="mt-3 border border-zinc-800 bg-[#060606]">
                            <div class="flex items-center justify-between gap-3 px-3 py-2 border-b border-zinc-800">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-zinc-500">Python Package Install</span>
                                <button type="button" @click="copy(pipCommand(selected), 'pip')" class="font-mono text-[10px] uppercase tracking-wider text-zinc-400 hover:text-white border border-zinc-700 px-2 py-0.5">
                                    <span x-text="copied === 'pip' ? 'COPIED' : 'COPY'"></span>
                                </button>
                            </div>
                            <div class="p-2.5 font-mono text-[11px] text-emerald-400 whitespace-pre-wrap break-all">
                                <span class="text-zinc-500">$ </span><span x-text="pipCommand(selected)"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Installer tools --}}
                    <div x-show="selected?.tools && selected.tools.length">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-2">Required Installers</p>
                        <div class="space-y-3">
                            <template x-for="tool in (selected?.tools || [])" :key="tool.id">
                                <div class="border border-zinc-800 bg-[#0b0b0b] p-4">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <span class="font-mono text-[10px] uppercase tracking-wider px-2 py-0.5 border border-zinc-700 text-zinc-400" x-text="tool.category"></span>
                                                <span class="font-mono text-[10px] uppercase tracking-wider px-2 py-0.5 border border-emerald-500/30 text-emerald-400" x-text="'VER: ' + tool.recommended_version"></span>
                                            </div>
                                            <p class="text-white font-bold uppercase tracking-wide text-sm" x-text="tool.name"></p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <a :href="tool.official_url" target="_blank" rel="noopener" class="font-mono text-[10px] uppercase tracking-wider text-zinc-400 hover:text-white border border-zinc-700 px-2.5 py-1.5">DOWNLOAD &nearr;</a>
                                            @auth
                                                <form method="POST" :action="`{{ url('/tools') }}/${tool.id}/toggle`">
                                                    @csrf
                                                    <button type="submit" class="font-mono text-[10px] uppercase tracking-wider px-2.5 py-1.5 border transition"
                                                        :class="tool.installed ? 'bg-emerald-500/15 border-emerald-500 text-emerald-400' : 'border-zinc-700 text-zinc-300 hover:border-white hover:text-white'"
                                                        x-text="tool.installed ? 'INSTALLED' : 'MARK INSTALLED'"></button>
                                                </form>
                                            @else
                                                <a href="{{ route('login') }}" class="font-mono text-[10px] uppercase tracking-wider px-2.5 py-1.5 border border-zinc-700 text-zinc-300 hover:border-white">LOGIN TO TRACK</a>
                                            @endauth
                                        </div>
                                    </div>

                                    <div class="mt-3 grid md:grid-cols-2 gap-3">
                                        <div class="border border-zinc-800 bg-[#060606]">
                                            <div class="flex items-center justify-between px-3 py-2 border-b border-zinc-800">
                                                <span class="font-mono text-[10px] text-zinc-500 uppercase tracking-wider">Windows (winget)</span>
                                                <button type="button" @click="copy(tool.win_install_cmd, 'w-' + tool.id)" class="font-mono text-[10px] uppercase tracking-wider text-zinc-400 hover:text-white border border-zinc-700 px-2 py-0.5" :disabled="!tool.win_install_cmd">
                                                    <span x-text="copied === ('w-' + tool.id) ? 'COPIED' : 'COPY'"></span>
                                                </button>
                                            </div>
                                            <div class="p-3 font-mono text-[11px] text-emerald-400 whitespace-pre-wrap break-all min-h-[44px]">
                                                <span class="text-zinc-500">$ </span><span x-text="tool.win_install_cmd || 'Manual install - gunakan official download.'"></span>
                                            </div>
                                        </div>
                                        <div class="border border-zinc-800 bg-[#060606]">
                                            <div class="flex items-center justify-between px-3 py-2 border-b border-zinc-800">
                                                <span class="font-mono text-[10px] text-zinc-500 uppercase tracking-wider">macOS (brew)</span>
                                                <button type="button" @click="copy(tool.mac_install_cmd, 'm-' + tool.id)" class="font-mono text-[10px] uppercase tracking-wider text-zinc-400 hover:text-white border border-zinc-700 px-2 py-0.5" :disabled="!tool.mac_install_cmd">
                                                    <span x-text="copied === ('m-' + tool.id) ? 'COPIED' : 'COPY'"></span>
                                                </button>
                                            </div>
                                            <div class="p-3 font-mono text-[11px] text-emerald-400 whitespace-pre-wrap break-all min-h-[44px]">
                                                <span class="text-zinc-500">$ </span><span x-text="tool.mac_install_cmd || 'Manual install - gunakan official download.'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
