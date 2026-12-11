<x-guest-layout>
    <div class="text-center">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-indigo-50 text-3xl">✉️</div>
        <h1 class="mt-4 text-3xl font-black">Verify your email</h1>
        <p class="mt-2 text-sm text-slate-500">
            We sent a 6-digit code to <b>{{ auth()->user()->email }}</b>. The code expires in 15 minutes.
        </p>
    </div>

    @if(session('success'))
        <div class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mt-4 rounded-xl bg-rose-50 p-3 text-sm font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    @if((app()->environment('local') || config('app.debug')) && session('dev_verification_code'))
        <div class="mt-5 rounded-2xl border-2 border-amber-300 bg-amber-50 p-5 text-center">
            <div class="text-xs font-black uppercase tracking-[.2em] text-amber-700">Local Development Code</div>
            <div class="mt-2 text-4xl font-black tracking-[.28em] text-slate-900">
                {{ session('dev_verification_code') }}
            </div>
            <p class="mt-2 text-xs text-amber-700">This box is shown only in local/debug mode. It is hidden in production.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('verification.code.verify') }}" class="mt-6">
        @csrf
        <input
            name="code"
            inputmode="numeric"
            maxlength="6"
            required
            autofocus
            class="w-full rounded-xl border-slate-200 py-4 text-center text-3xl font-black tracking-[.5em]"
            placeholder="000000"
        >
        <x-input-error :messages="$errors->get('code')" class="mt-2"/>
        <button class="mt-4 w-full rounded-xl bg-indigo-600 py-3.5 font-black text-white">
            Verify & Continue
        </button>
    </form>

    <form method="POST" action="{{ route('verification.code.resend') }}" class="mt-3">
        @csrf
        <button class="w-full rounded-xl border py-3 font-bold">Send a new code</button>
    </form>
</x-guest-layout>
