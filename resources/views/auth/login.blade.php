<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="border-b border-zinc-800 pb-4 mb-6 font-mono text-xs flex justify-between">
        <span class="text-emerald-400">01 // AUTHENTICATE</span>
        <span class="text-zinc-500">LOG IN</span>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">EMAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">PASSWORD</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded-none border-zinc-800 bg-[#080808] text-emerald-400 shadow-none focus:ring-emerald-400">
                <span class="ms-2 font-mono text-[11px] uppercase tracking-wider text-zinc-500">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6 gap-4">
            @if (Route::has('password.request'))
                <a class="font-mono text-[11px] uppercase tracking-wider text-zinc-500 hover:text-white" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @else
                <span></span>
            @endif

            <button type="submit" class="bg-white hover:bg-emerald-400 text-zinc-950 font-mono text-xs font-bold px-5 py-2.5 rounded-none transition">
                {{ __('Log in') }}
            </button>
        </div>
    </form>

    <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between font-mono text-xs">
        <span class="text-zinc-500">NO ACCOUNT YET?</span>
        <a href="{{ route('register') }}" class="text-emerald-400 hover:underline">SIGN UP -&gt;</a>
    </div>
</x-guest-layout>
