<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-[#08090A]/90 backdrop-blur-md border-b border-[#1F2428]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="w-7 h-7 border border-white/80 flex items-center justify-center font-mono text-xs font-bold text-white">HC</span>
                    <span class="font-sans font-bold text-sm tracking-wide text-white uppercase">HowToComSci</span>
                </a>

                <div class="hidden lg:flex items-center gap-6 font-mono text-xs uppercase tracking-[0.15em]">
                    <a href="{{ route('curriculum.index') }}" class="{{ request()->routeIs('curriculum.*') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Curriculum</a>
                    <a href="{{ route('perks.index') }}" class="{{ request()->routeIs('perks.*') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Student Perks</a>
                    <a href="{{ route('guides.index') }}" class="{{ request()->routeIs('guides.*') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Pocket Guides</a>
                    <a href="{{ route('notes.index') }}" class="{{ request()->routeIs('notes.*') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Notes Thread</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Dashboard</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-emerald-400' : 'text-gray-400 hover:text-white' }}">Admin</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @auth
                    <span class="border border-emerald-500/40 bg-emerald-500/10 text-emerald-400 font-mono text-xs px-2.5 py-1">
                        [ {{ auth()->user()->reputation_points }} PTS // {{ strtoupper(auth()->user()->tier_badge) }} ]
                    </span>
                    <a href="{{ route('profile.edit') }}" class="border border-[#2A3036] px-3 py-1.5 font-mono text-xs uppercase tracking-wider text-gray-300 hover:border-white hover:text-white">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-white text-black px-3.5 py-1.5 font-mono text-xs font-semibold uppercase tracking-wider hover:bg-gray-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="border border-[#2A3036] px-3.5 py-1.5 font-mono text-xs uppercase tracking-wider text-gray-300 hover:border-white hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-zinc-950 hover:bg-emerald-400 font-mono text-xs font-bold px-4 py-2 rounded-none transition">SIGN UP</a>
                @endauth
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 border border-[#2A3036] text-gray-400 hover:text-white hover:border-white transition">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-[#1F2428] bg-[#0B0D0F]">
        <div class="px-4 py-3 space-y-2 font-mono text-xs uppercase tracking-wider">
            <a href="{{ route('curriculum.index') }}" class="block py-1 {{ request()->routeIs('curriculum.*') ? 'text-emerald-400' : 'text-gray-400' }}">Curriculum</a>
            <a href="{{ route('perks.index') }}" class="block py-1 {{ request()->routeIs('perks.*') ? 'text-emerald-400' : 'text-gray-400' }}">Student Perks</a>
            <a href="{{ route('guides.index') }}" class="block py-1 {{ request()->routeIs('guides.*') ? 'text-emerald-400' : 'text-gray-400' }}">Pocket Guides</a>
            <a href="{{ route('notes.index') }}" class="block py-1 {{ request()->routeIs('notes.*') ? 'text-emerald-400' : 'text-gray-400' }}">Notes Thread</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block py-1 {{ request()->routeIs('dashboard') ? 'text-emerald-400' : 'text-gray-400' }}">Dashboard</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block py-1 {{ request()->routeIs('admin.*') ? 'text-emerald-400' : 'text-gray-400' }}">Admin</a>
                @endif
            @endauth
        </div>
        <div class="border-t border-[#1F2428] px-4 py-3 flex flex-wrap gap-2">
            @auth
                <a href="{{ route('profile.edit') }}" class="border border-[#2A3036] px-3 py-1.5 font-mono text-xs uppercase text-gray-300">Profile</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="bg-white text-black px-3 py-1.5 font-mono text-xs uppercase font-semibold">Logout</button></form>
            @else
                <a href="{{ route('login') }}" class="border border-[#2A3036] px-3 py-1.5 font-mono text-xs uppercase text-gray-300">Login</a>
                <a href="{{ route('register') }}" class="bg-white text-zinc-950 hover:bg-emerald-400 font-mono text-xs font-bold px-4 py-2 rounded-none transition">SIGN UP</a>
            @endauth
        </div>
    </div>
</nav>