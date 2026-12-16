<x-public-layout>
    <x-slot name="title">Student Perks</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">02 // Educational Licenses</p>
            <h1 class="mt-3 text-3xl md:text-4xl font-extrabold uppercase tracking-tight text-white">BINUS Student Developer Perks</h1>
            <p class="mt-3 text-gray-400 max-w-2xl">Klaim benefit gratis pakai identitas mahasiswa. Tandai status klaim agar progresmu tercatat.</p>
        </div>

        <div class="mb-6 border border-zinc-800 bg-[#0d0d0d] p-5 rounded-none">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-emerald-400">Catatan // Verifikasi Benefit</p>
            <p class="mt-2 text-sm text-zinc-400 leading-relaxed">Untuk aktivasi, masa berlaku, dan ketersediaan benefit, hubungi pihak BINUS (SLC / BINUS Library / IT Support). Ketentuan tiap provider dapat berubah sewaktu-waktu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            @forelse($perks as $perk)
                <div class="border border-zinc-800 bg-[#0d0d0d] hover:border-emerald-500/60 p-6 rounded-none transition flex flex-col justify-between">
                    <div>
                        <div class="font-mono text-xs flex items-center justify-between gap-3">
                            <span class="text-zinc-500 uppercase tracking-wider">{{ $perk->provider }}</span>
                            @if($perk->requires_binus_email)
                                <span class="text-emerald-400 uppercase tracking-wider">@binus.ac.id</span>
                            @endif
                        </div>
                        <h2 class="text-lg md:text-xl font-bold text-white uppercase tracking-tight mt-2">{{ $perk->title }}</h2>
                        <p class="text-sm text-zinc-400 leading-relaxed mt-3">{{ $perk->benefit_summary }}</p>

                        <div class="border border-zinc-800 bg-[#080808] rounded-none mt-4" x-data="{ open: false }">
                            <button type="button" @click="open = !open" class="w-full px-4 py-3 flex items-center justify-between font-mono text-xs text-zinc-400 hover:text-white hover:bg-zinc-900/50 transition cursor-pointer">
                                <span class="uppercase tracking-wider">CLAIM STEPS</span>
                                <span class="text-emerald-400" x-text="open ? '- HIDE STEPS' : '+ SHOW STEPS'"></span>
                            </button>
                            <div x-show="open" x-cloak class="border-t border-zinc-800 px-4 py-3.5 text-xs font-mono text-zinc-300 space-y-2 leading-relaxed whitespace-pre-line">{{ $perk->claim_steps }}</div>
                        </div>
                    </div>

                    <div class="border-t border-zinc-800 pt-4 mt-6 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                        <a href="{{ $perk->claim_url }}" target="_blank" rel="noopener" class="text-zinc-400 hover:text-emerald-400 uppercase tracking-wider">&nearr; CLAIM PORTAL</a>
                        @auth
                            <form method="POST" action="{{ route('perks.toggle', $perk) }}">
                                @csrf
                                <button type="submit" class="font-mono text-xs uppercase tracking-wider {{ in_array($perk->id, $claimedIds) ? 'text-emerald-400 hover:text-emerald-300' : 'text-zinc-400 hover:text-white' }}">
                                    {{ in_array($perk->id, $claimedIds) ? '✓ CLAIMED' : 'MARK CLAIMED' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="font-mono text-xs uppercase tracking-wider text-zinc-500 hover:text-white">LOGIN TO TRACK</a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 border border-zinc-800 bg-[#0d0d0d] p-8 text-center font-mono text-xs uppercase tracking-wider text-zinc-500">No perks available.</div>
            @endforelse
        </div>
    </div>
</x-public-layout>
