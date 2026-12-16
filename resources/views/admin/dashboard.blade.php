<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Admin Console // Master Data</p>
            <h2 class="mt-2 text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white">System Administration</h2>
            <p class="mt-2 text-sm text-gray-400">Kelola courses, tools, perks, guides, dan verifikasi catatan.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="border border-[#1F2428] bg-[#0E1012] p-5"><p class="font-mono text-[11px] uppercase tracking-wider text-gray-500">Users</p><p class="mt-2 text-3xl font-extrabold text-white">{{ $usersCount }}</p></div>
                <div class="border border-[#1F2428] bg-[#0E1012] p-5"><p class="font-mono text-[11px] uppercase tracking-wider text-gray-500">Courses</p><p class="mt-2 text-3xl font-extrabold text-white">{{ $courses->count() }}</p></div>
                <div class="border border-[#1F2428] bg-[#0E1012] p-5"><p class="font-mono text-[11px] uppercase tracking-wider text-gray-500">Tools</p><p class="mt-2 text-3xl font-extrabold text-white">{{ $tools->count() }}</p></div>
                <div class="border border-[#1F2428] bg-[#0E1012] p-5"><p class="font-mono text-[11px] uppercase tracking-wider text-gray-500">Pending Notes</p><p class="mt-2 text-3xl font-extrabold {{ $pendingNotes->count() ? 'text-amber-400' : 'text-white' }}">{{ $pendingNotes->count() }}</p></div>
            </div>

            @if($pendingNotes->count())
            <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Queue // Verification</p>
                <h3 class="mt-2 text-lg font-bold uppercase text-white mb-4">Notes Pending Verification</h3>
                <div class="space-y-3">
                    @foreach($pendingNotes as $note)
                        <div class="border border-[#1F2428] bg-[#0B0D0F] p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div>
                                <p class="font-semibold text-white">{{ $note->title }}</p>
                                <p class="mt-1 font-mono text-[11px] text-gray-500 uppercase">{{ $note->course_label }} // {{ $note->author->name }} // {{ $note->exam_period }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ $note->external_url }}" target="_blank" class="px-3 py-2 border border-[#2A3036] text-gray-300 font-mono text-xs uppercase tracking-wider hover:border-white">Open</a>
                                <form method="POST" action="{{ route('notes.verify', $note) }}">@csrf @method('PATCH')
                                    <button class="px-3 py-2 bg-white text-black font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Verify</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="grid lg:grid-cols-2 gap-6">
                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">Add Course</p>
                    <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-3">
                        @csrf
                        <input name="code" placeholder="CODE (e.g. COMP6047001)" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="name" placeholder="Course name" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <select name="semester" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                            <option value="1">SEMESTER 1</option><option value="2">SEMESTER 2</option><option value="3">SEMESTER 3</option>
                        </select>
                        <textarea name="description" placeholder="Description (optional)" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" rows="2"></textarea>
                        <button class="bg-white text-black px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Save Course</button>
                    </form>
                </div>

                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">Add Tool</p>
                    <form method="POST" action="{{ route('admin.tools.store') }}" class="space-y-3">
                        @csrf
                        <input name="name" placeholder="Tool name" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <div class="grid grid-cols-2 gap-3">
                            <select name="category" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="compiler">COMPILER</option><option value="ide">IDE</option><option value="runtime">RUNTIME</option><option value="database">DATABASE</option><option value="utility">UTILITY</option>
                            </select>
                            <select name="install_type" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="script">SCRIPT</option><option value="manual_link">MANUAL_LINK</option>
                            </select>
                        </div>
                        <input name="recommended_version" placeholder="Recommended version" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="official_url" placeholder="Official URL" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="win_install_cmd" placeholder="Windows install command (optional)" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500">
                        <input name="mac_install_cmd" placeholder="macOS install command (optional)" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500">
                        <textarea name="short_description" placeholder="Short description" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" rows="2" required></textarea>
                        <div>
                            <p class="font-mono text-[11px] uppercase tracking-wider text-gray-500 mb-2">Assign to courses (optional)</p>
                            <div class="max-h-32 overflow-auto border border-[#1F2428] bg-[#08090A] p-2 space-y-1">
                                @foreach($courses as $course)
                                    <label class="flex items-center gap-2 text-xs text-gray-300"><input type="checkbox" name="course_ids[]" value="{{ $course->id }}" class="rounded-none border-[#2A3036] bg-[#08090A] text-emerald-500 focus:ring-emerald-500"> {{ $course->code }} - {{ $course->name }}</label>
                                @endforeach
                            </div>
                        </div>
                        <button class="bg-white text-black px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Save Tool</button>
                    </form>
                </div>

                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">Add Student Perk</p>
                    <form method="POST" action="{{ route('admin.perks.store') }}" class="space-y-3">
                        @csrf
                        <input name="title" placeholder="Perk title" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="provider" placeholder="Provider" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="benefit_summary" placeholder="Benefit summary" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <input name="claim_url" placeholder="Claim URL" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <textarea name="claim_steps" placeholder="Claim steps (one per line)" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" rows="4" required></textarea>
                        <button class="bg-white text-black px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Save Perk</button>
                    </form>
                </div>

                <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">Add Pocket Guide</p>
                    <form method="POST" action="{{ route('admin.guides.store') }}" class="space-y-3">
                        @csrf
                        <input name="title" placeholder="Guide title" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <div class="grid grid-cols-2 gap-3">
                            <select name="category" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                                <option value="github">GITHUB WORKFLOW</option><option value="shortcuts">SHORTCUT PENTING UNTUK CODING</option><option value="os_hygiene">OS &amp; PATH HYGIENE</option><option value="debugging">PROPER DEBUGGING</option><option value="vscode">VS CODE ERGONOMICS</option><option value="leetcode">LEETCODE MENTAL TEST</option>
                            </select>
                            <input name="reading_time" placeholder="e.g. 3 min read" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        </div>
                        <input name="summary" placeholder="Summary" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" required>
                        <textarea name="content_markdown" placeholder="Markdown content" class="w-full bg-[#08090A] border-[#2A3036] text-gray-200 font-mono text-xs rounded-none focus:border-emerald-500 focus:ring-emerald-500" rows="5" required></textarea>
                        <label class="flex items-center gap-2 font-mono text-xs text-gray-400"><input type="checkbox" name="is_optional" value="1" class="rounded-none border-[#2A3036] bg-[#08090A] text-emerald-500 focus:ring-emerald-500"> MARK AS OPTIONAL</label>
                        <button class="bg-white text-black px-4 py-2 font-mono text-xs font-bold uppercase tracking-wider hover:bg-gray-200">Save Guide</button>
                    </form>
                </div>
            </div>

            <div class="border border-[#1F2428] bg-[#0E1012] p-6">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400 mb-4">Registry Snapshot</p>
                <div class="grid md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-gray-500 mb-2">Courses</p>
                        <ul class="space-y-1 text-gray-300">
                            @foreach($courses as $c)<li class="flex gap-2"><span class="text-emerald-400 font-mono text-xs">{{ $c->code }}</span><span>{{ $c->name }}</span><span class="text-gray-600 font-mono text-xs">S{{ $c->semester }}</span></li>@endforeach
                        </ul>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-gray-500 mb-2">Tools</p>
                        <ul class="space-y-1 text-gray-300">
                            @foreach($tools as $t)<li>{{ $t->name }} <span class="text-gray-500 font-mono text-xs">({{ $t->recommended_version }})</span></li>@endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>