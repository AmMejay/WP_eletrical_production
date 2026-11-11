<x-guest-layout>
    <x-slot name="title">Confirmar senha</x-slot>

    <div class="mb-8">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
            <x-icon name="shield" class="h-6 w-6" />
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-navy-900">Área segura</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full min-h-12 text-base">
            {{ __('Confirm') }}
        </x-primary-button>
    </form>
</x-guest-layout>
