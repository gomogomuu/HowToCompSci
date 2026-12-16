<x-guest-layout>
    <div class="mb-4 text-sm text-gray-400 font-mono text-xs leading-6">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-mono text-xs text-emerald-400 border border-emerald-500/40 bg-emerald-500/10 px-3 py-2">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="font-mono text-[11px] uppercase tracking-wider text-gray-400 hover:text-white">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
