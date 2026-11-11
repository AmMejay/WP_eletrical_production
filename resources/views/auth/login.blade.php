<x-guest-layout>
    <x-slot name="title">Entrar</x-slot>

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
            Área do cliente
        </p>

        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">
            Entrar na conta
        </h1>

        <p class="mt-2 text-sm text-slate-600">
            Informe seus dados para continuar.
        </p>
    </div>

    <!-- Mensagem de sessão -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- E-mail -->
        <div>
            <x-input-label for="email" :value="__('E-mail')" />

            <x-text-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="voce@exemplo.com" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Senha -->
        <div>
            <div class="flex items-end justify-between gap-3">
                <x-input-label for="password" :value="__('Senha')" />

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="mb-1.5 text-sm font-semibold text-navy-600 underline-offset-4 transition hover:text-navy-900 hover:underline">
                        Esqueceu a senha?
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Digite sua senha" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Lembrar de mim -->
        <label for="remember_me" class="inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-sm text-slate-700">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-slate-300 text-navy-900 focus:ring-amber-400">
            <span>Lembrar de mim</span>
        </label>

        <!-- Botão -->
        <x-primary-button class="w-full min-h-12 text-base">
            Entrar na minha conta
            <x-icon name="arrow-right" class="h-4 w-4" />
        </x-primary-button>

        <p class="pt-2 text-center text-sm text-slate-600">
            Ainda não possui uma conta?
            <a href="{{ route('register') }}"
                class="ml-1 font-bold text-navy-900 underline-offset-4 hover:underline">
                Cadastre-se
            </a>
        </p>
    </form>
</x-guest-layout>
