<x-guest-layout>
    <x-slot name="title">Redefinir senha</x-slot>

    <div class="mb-8">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
            <x-icon name="key" class="h-6 w-6" />
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-navy-900">Criar nova senha</h1>
        <p class="mt-2 text-sm text-slate-600">Escolha uma senha forte para proteger sua conta.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full min-h-12 text-base">
            {{ __('Reset Password') }}
        </x-primary-button>
    </form>
</x-guest-layout>
