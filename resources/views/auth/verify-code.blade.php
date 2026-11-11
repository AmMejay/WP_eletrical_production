<x-guest-layout>
    <x-slot name="title">Verificação de conta</x-slot>

    <x-slot name="aside">
        <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-400">
            <x-icon name="shield" class="h-3.5 w-3.5" />
            Verificação em duas etapas
        </span>
        <h1 class="mt-6 text-4xl font-extrabold leading-tight xl:text-5xl">
            Sua conta protegida como uma boa instalação.
        </h1>
        <p class="mt-5 leading-relaxed text-navy-200">
            O código de verificação garante que só você acesse seus agendamentos e dados.
        </p>
    </x-slot>

    <div class="text-center sm:text-left">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-navy-900 text-amber-400 sm:mx-0">
            <x-icon name="mail" class="h-7 w-7" />
        </span>

        <h2 class="mt-6 text-3xl font-extrabold tracking-tight text-navy-900">Verifique seu e-mail</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">
            Enviamos um código de verificação de 6 dígitos para o seu e-mail. Insira-o abaixo para ativar sua conta.
        </p>
    </div>

    <!-- Mensagens de Erro -->
    @if ($errors->has('code'))
        <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ $errors->first('code') }}
        </div>
    @endif

    @if (session('status') === 'verification-link-sent')
        <div role="status" class="mt-6 flex items-start gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
            <x-icon name="check" class="mt-0.5 h-4 w-4" />
            Um novo código foi enviado para o seu e-mail.
        </div>
    @endif

    <!-- O action DEVE chamar explicitamente a rota POST de checagem -->
    <form action="{{ route('verification.check') }}" method="POST" class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="code" class="mb-1.5 block text-sm font-semibold text-charcoal">Código de verificação</label>
            <input type="text"
                   name="code"
                   id="code"
                   maxlength="6"
                   required
                   autofocus
                   inputmode="numeric"
                   autocomplete="one-time-code"
                   placeholder="000000"
                   aria-describedby="code-help"
                   class="block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-4 text-center font-mono text-3xl font-bold tracking-[0.5em] text-navy-900 placeholder:text-slate-300 transition focus:border-navy-700 focus:ring-4 focus:ring-amber-400/50"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            <p id="code-help" class="mt-2 text-xs text-slate-500">Não recebeu? Verifique a caixa de spam ou reenvie o código.</p>
        </div>

        <x-primary-button class="w-full min-h-12 text-base">
            <x-icon name="shield" class="h-4 w-4" />
            Confirmar código
        </x-primary-button>
    </form>

    <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-4 text-sm">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center rounded-lg font-semibold text-navy-700 underline-offset-4 hover:text-navy-900 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">Reenviar código</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center gap-1.5 rounded-lg text-slate-600 hover:text-charcoal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                <x-icon name="logout" class="h-4 w-4" />
                Sair
            </button>
        </form>
    </div>
</x-guest-layout>
