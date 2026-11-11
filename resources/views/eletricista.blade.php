<x-app-layout>
    <x-slot name="title">Painel do eletricista</x-slot>

    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold text-slate-500">Olá, {{ Auth::user()->name }}</p>
                <h2 class="text-2xl font-extrabold tracking-tight text-navy-900">
                    Painel do eletricista
                </h2>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-sm font-semibold text-green-700 ring-1 ring-green-600/20">
                <span class="h-2 w-2 rounded-full bg-green-600"></span>
                Conta ativa
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Resumo --}}
            <section aria-label="Resumo" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach ([['calendar', 'Agendados hoje'], ['clock', 'Em andamento'], ['check', 'Concluídos']] as [$icon, $label])
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                            <p class="text-2xl font-extrabold text-navy-900">—</p>
                        </div>
                    </div>
                @endforeach
            </section>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Serviços atribuídos --}}
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
                    <header class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                        <h3 class="font-bold text-navy-900">Serviços atribuídos</h3>
                    </header>

                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-400 text-navy-950">
                            <x-icon name="wrench" class="h-8 w-8" />
                        </div>
                        <p class="mt-5 text-lg font-bold text-navy-900">Nenhum serviço atribuído</p>
                        <p class="mx-auto mt-2 max-w-sm text-sm text-slate-600">
                            Quando um cliente agendar um serviço com você, ele aparecerá aqui.
                        </p>
                    </div>
                </section>

                {{-- Atalhos --}}
                <aside class="space-y-4">
                    <div class="rounded-2xl bg-navy-900 p-6 text-white">
                        <x-icon name="shield" class="h-6 w-6 text-amber-400" />
                        <p class="mt-3 font-bold">Mantenha seu perfil atualizado</p>
                        <p class="mt-1 text-sm text-navy-200">Clientes confiam mais em perfis completos.</p>
                        <a href="{{ route('profile.edit') }}"
                           class="mt-5 inline-flex min-h-11 items-center gap-2 rounded-lg bg-amber-400 px-4 text-sm font-bold text-navy-950 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Editar perfil
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </aside>
            </div>

        </div>
    </div>
</x-app-layout>
