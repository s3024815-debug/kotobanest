<x-guest-layout>
    <div class="text-center">
        <div class="kb-otp-icon mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-indigo-50 text-3xl">✉️</div>
        <h1 class="mt-4 text-3xl font-black">Verify your email</h1>
        <p class="mt-2 text-sm text-slate-500">
            Enter the 6-digit code sent to <b class="break-all">{{ auth()->user()->email }}</b>. Each code expires in 15 minutes.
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


    <form method="POST" action="{{ route('verification.code.verify') }}" class="mt-6">
        @csrf
        <input
            name="code"
            type="text"
            inputmode="numeric"
            autocomplete="one-time-code"
            pattern="[0-9]{6}"
            aria-label="Six-digit verification code"
            maxlength="6"
            required
            autofocus
            class="w-full rounded-xl border-slate-200 py-4 text-center text-3xl font-black tracking-[.25em] sm:tracking-[.5em]"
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
    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">@csrf<button class="text-sm font-semibold text-indigo-600">Use a different account</button></form>
</x-guest-layout>
