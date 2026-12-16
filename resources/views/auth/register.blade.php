<x-guest-layout>
    <div x-data="{ binusian: {{ old('is_binusian', '1') == '0' ? 'false' : 'true' }} }">
        <div class="border-b border-zinc-800 pb-4 mb-6 font-mono text-xs flex justify-between">
            <span class="text-emerald-400">01 // ACCOUNT INITIALIZATION</span>
            <span class="text-zinc-500">SIGN UP</span>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="is_binusian" value="{{ old('is_binusian', '1') }}" :value="binusian ? '1' : '0'">

            <div class="grid grid-cols-2 border border-zinc-800 mb-5 font-mono text-xs">
                <button type="button" @click="binusian = true"
                    :class="binusian ? 'bg-white text-zinc-950 font-bold' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/50'"
                    class="px-4 py-2.5 uppercase tracking-wider transition">BINUSIAN</button>
                <button type="button" @click="binusian = false"
                    :class="!binusian ? 'bg-white text-zinc-950 font-bold' : 'text-zinc-400 hover:text-white hover:bg-zinc-900/50'"
                    class="px-4 py-2.5 uppercase tracking-wider transition border-l border-zinc-800">NON-BINUSIAN</button>
            </div>
            <x-input-error :messages="$errors->get('is_binusian')" class="mb-3" />

            <div>
                <label for="name" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">FULL NAME</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <label for="email" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">EMAIL</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div x-show="binusian" x-cloak class="mt-4">
                <label for="binus_batch" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">BINUSIAN BATCH</label>
                <select id="binus_batch" name="binus_batch" :disabled="!binusian"
                    class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
                    <option value="" disabled>SELECT BATCH (E.G. B28)</option>
                    @foreach(['B25', 'B26', 'B27', 'B28', 'B29', 'B30'] as $batch)
                        <option value="{{ $batch }}" @selected(old('binus_batch', 'B28') === $batch)>{{ $batch }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('binus_batch')" class="mt-2" />
            </div>

            <div class="mt-4">
                <label for="password" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">PASSWORD</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4">
                <label for="password_confirmation" class="block font-mono text-[11px] uppercase tracking-wider text-zinc-500 mb-1">CONFIRM PASSWORD</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="bg-[#080808] border border-zinc-800 focus:border-emerald-400 text-white font-mono text-xs rounded-none w-full px-3.5 py-2.5">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="w-full bg-white hover:bg-emerald-400 text-zinc-950 font-mono text-xs font-bold py-3 rounded-none transition mt-2">
                CREATE ACCOUNT
            </button>
        </form>

        <div class="border-t border-zinc-800 pt-4 mt-6 flex items-center justify-between font-mono text-xs">
            <span class="text-zinc-500">ALREADY HAVE AN ACCOUNT?</span>
            <a href="{{ route('login') }}" class="text-emerald-400 hover:underline">LOG IN -&gt;</a>
        </div>
    </div>
</x-guest-layout>
