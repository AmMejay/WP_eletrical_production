<x-app-layout>
    <x-slot name="title">Meus agendamentos</x-slot>

    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold text-slate-500">Olá, {{ Auth::user()->name }}</p>
                <h2 class="text-2xl font-extrabold tracking-tight text-navy-900">
                    Meus agendamentos
                </h2>
            </div>

            <a href="{{ route('welcome') }}#servicos"
               class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-amber-400 px-5 text-sm font-bold text-navy-950 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                <x-icon name="bolt" class="h-4 w-4" />
                Novo serviço
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-lg font-bold text-navy-900">
                    Acompanhe seus serviços
                </h1>

                <p class="mt-1 text-sm text-slate-600">
                    Consulte seus agendamentos e acompanhe o andamento.
                </p>
            </div>

            @php
                $statusClasses = [
                    'pending' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
                    'confirmed' => 'bg-green-50 text-green-700 ring-green-600/20',
                    'in_progress' => 'bg-navy-50 text-navy-700 ring-navy-600/20',
                    'completed' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
                    'canceled' => 'bg-red-50 text-red-700 ring-red-600/20',
                ];

                $statusNames = [
                    'pending' => 'Pendente',
                    'confirmed' => 'Confirmado',
                    'in_progress' => 'Em andamento',
                    'completed' => 'Concluído',
                    'canceled' => 'Cancelado',
                ];
            @endphp

            <div class="grid gap-4 lg:grid-cols-2">
                @forelse ($agendamentos as $agendamento)
                    @php
                        $status = $agendamento->status;
                    @endphp

                    <article class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:border-navy-200 hover:shadow-md">

                        <div class="flex items-start justify-between gap-4 p-6">
                            <div class="flex items-start gap-4">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
                                    <x-icon name="wrench" class="h-5 w-5" />
                                </span>

                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                        Agendamento #{{ $agendamento->id }}
                                    </p>

                                    <h3 class="mt-0.5 text-lg font-bold text-navy-900">
                                        Serviço solicitado
                                    </h3>

                                    <p class="mt-2 flex items-center gap-1.5 text-sm text-slate-600">
                                        <x-icon name="calendar" class="h-4 w-4 text-navy-500" />
                                        Data:
                                        {{ $agendamento->appointment_at }}
                                    </p>

                                    @if ($agendamento->description_appointment)
                                        <p class="mt-2 text-sm text-slate-600">
                                            {{ $agendamento->description_appointment }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <span class="inline-flex shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1
                                {{ $statusClasses[$status] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20' }}">
                                {{ $statusNames[$status] ?? $status }}
                            </span>
                        </div>

                        <div class="mt-auto border-t border-slate-100 px-6 py-3">
                            <p class="text-sm text-slate-500">
                                Acompanhe aqui as atualizações do seu serviço.
                            </p>
                        </div>
                    </article>

                @empty
                    <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white px-6 py-14 text-center lg:col-span-2">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-400 text-navy-950">
                            <x-icon name="bolt" class="h-8 w-8" />
                        </div>

                        <h3 class="mt-5 text-xl font-bold text-navy-900">
                            Nenhum agendamento ainda
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-slate-600">
                            Quando você solicitar um serviço, ele aparecerá
                            aqui para que possa acompanhar o andamento.
                        </p>

                        <a href="{{ route('welcome') }}"
                           class="mt-6 inline-flex min-h-11 items-center gap-2 rounded-lg bg-navy-900 px-6 font-semibold text-white transition hover:bg-navy-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2">
                            Voltar ao início
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
