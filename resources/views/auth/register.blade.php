<x-guest-layout>
    <x-slot name="title">Criar conta</x-slot>

    <x-slot name="aside">
        <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-400">
            <x-icon name="bolt" class="h-3.5 w-3.5" />
            Energia para seus projetos
        </span>
        <h1 class="mt-6 text-4xl font-extrabold leading-tight xl:text-5xl">
            Soluções elétricas com
            <span class="text-amber-400">qualidade e confiança.</span>
        </h1>
        <p class="mt-5 leading-relaxed text-navy-200">
            Crie sua conta para conhecer nossos serviços e facilitar seu contato com nossa equipe.
        </p>
    </x-slot>

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
            Cadastro
        </p>

        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">
            Crie sua conta
        </h2>

        <p class="mt-2 text-sm text-slate-600">
            Preencha seus dados para começar.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nome completo" />

            <x-text-input id="name" type="text" name="name"
                value="{{ old('name') }}" required autofocus
                autocomplete="name" placeholder="Digite seu nome completo" />

            @error('name')
                <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <x-input-label for="email" value="E-mail" />

                <x-text-input id="email" type="email" name="email"
                    value="{{ old('email') }}" required
                    autocomplete="username" placeholder="voce@exemplo.com" />

                @error('email')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-input-label for="phone" value="Telefone" />

                <x-text-input id="phone" type="tel" name="phone"
                    value="{{ old('phone') }}" required
                    autocomplete="tel" placeholder="(00) 00000-0000" />

                @error('phone')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-input-label for="password" value="Senha" />

                <x-text-input id="password" type="password" name="password"
                    required autocomplete="new-password"
                    placeholder="Crie uma senha" />

                @error('password')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Confirmar senha" />

                <x-text-input id="password_confirmation" type="password"
                    name="password_confirmation" required
                    autocomplete="new-password" placeholder="Repita sua senha" />

                @error('password_confirmation')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="role" value="Tipo de conta" />

                <select
                    id="role"
                    name="role"
                    required
                    class="block w-full rounded-lg border-slate-300 bg-white px-4 py-3 text-sm text-charcoal shadow-sm transition focus:border-navy-600 focus:ring-2 focus:ring-amber-400/60">
                    <option value="user">Cliente</option>
                    <option value="electrician">Eletricista</option>
                </select>

                @error('role')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <x-primary-button class="w-full min-h-12 text-base">
            Criar minha conta
            <x-icon name="arrow-right" class="h-4 w-4" />
        </x-primary-button>

        <p class="pt-2 text-center text-sm text-slate-600">
            Já possui uma conta?
            <a href="{{ route('login') }}"
                class="ml-1 font-bold text-navy-900 underline-offset-4 hover:underline">
                Entrar
            </a>
        </p>
    </form>
</x-guest-layout>
