<x-guest-layout>
    <x-slot name="title">Verificar e-mail</x-slot>

    <div class="mb-6">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
            <x-icon name="mail" class="h-6 w-6" />
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-navy-900">Verifique seu e-mail</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button class="w-full sm:w-auto">
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg text-sm font-semibold text-slate-600 hover:text-charcoal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 sm:w-auto">
                <x-icon name="logout" class="h-4 w-4" />
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
