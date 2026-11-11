<x-guest-layout>
    <x-slot name="title">Recuperar senha</x-slot>

    <div class="mb-8">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
            <x-icon name="key" class="h-6 w-6" />
        </span>

        <p class="mt-6 text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
            Recuperação de acesso
        </p>

        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">
            Esqueceu a senha?
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Sem problemas! Informe o e-mail utilizado no cadastro.
            Enviaremos um link para você criar uma nova senha.
        </p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Status da sessão -->
        <x-auth-session-status :status="session('status')" />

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
                autocomplete="email"
                placeholder="voce@exemplo.com" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Botão -->
        <x-primary-button class="w-full min-h-12 text-base">
            Enviar link de recuperação
            <x-icon name="arrow-right" class="h-4 w-4" />
        </x-primary-button>

        <p class="text-center text-sm text-slate-600">
            Lembrou sua senha?
            <a href="{{ route('login') }}"
                class="ml-1 font-bold text-navy-900 underline-offset-4 hover:underline">
                Entrar na conta
            </a>
        </p>
    </form>
</x-guest-layout>
