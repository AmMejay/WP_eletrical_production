<x-app-layout>
    <x-slot name="title">{{ $services->name }}</x-slot>

    <section class="bg-navy-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-200 transition hover:text-amber-400">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Voltar
            </a>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                {{ $services->name }}
            </h1>

            <p class="mt-3 max-w-2xl text-navy-200">
                Escolha a opção de serviço que melhor atende às suas necessidades.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($services_options as $service_option)
                <div class="flex flex-col rounded-2xl border bg-white p-6 shadow-sm transition duration-200 {{ $service_option->active ? 'border-slate-200 hover:border-navy-300 hover:shadow-lg' : 'border-slate-200 opacity-75' }}">

                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-xl font-bold text-navy-900">
                            {{ $service_option->name }}
                        </h2>

                        @if ($service_option->active)
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-600/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                Disponível
                            </span>
                        @else
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-red-600/20">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                Indisponível
                            </span>
                        @endif
                    </div>

                    <p class="mt-3 flex-1 leading-relaxed text-slate-600">
                        {{ $service_option->description }}
                    </p>

                    <dl class="mt-6 grid grid-cols-2 gap-3 border-t border-slate-100 pt-5">
                        <div class="rounded-xl bg-navy-50 p-3">
                            <dt class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-navy-600">
                                <x-icon name="tag" class="h-3.5 w-3.5" />
                                Preço
                            </dt>
                            <dd class="mt-1 font-bold text-navy-900">
                                @if ($service_option->price !== null)
                                    R$ {{ number_format($service_option->price, 2, ',', '.') }}
                                @else
                                    Negociar
                                @endif
                            </dd>
                        </div>

                        <div class="rounded-xl bg-navy-50 p-3">
                            <dt class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-navy-600">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                Duração
                            </dt>
                            <dd class="mt-1 font-bold text-navy-900">
                                {{ $service_option->duration_minutes ?
                                    $service_option->duration_minutes . ' minutos'
                                    : 'A definir' }}
                            </dd>
                        </div>
                    </dl>

                    @if ($service_option->active)
                        <a href="{{ route('address.join', $services->id) }}"
                           class="mt-6 inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-amber-400 px-4 font-bold text-navy-950 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                            Escolher opção
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <button disabled
                                class="mt-6 min-h-12 w-full cursor-not-allowed rounded-lg bg-slate-100 px-4 font-bold text-slate-500">
                            Indisponível
                        </button>
                    @endif

                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
