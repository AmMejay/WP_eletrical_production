<x-app-layout>
    <x-slot name="title">Agendar serviço</x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 md:py-14">

        {{-- Cabeçalho --}}
        <div class="mb-8">
            <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
                <x-icon name="calendar" class="h-4 w-4" />
                Etapa 2 de 2
            </p>

            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-navy-900">
                Agendar serviço
            </h1>

            <p class="mt-2 text-slate-600">
                Preencha os dados abaixo para solicitar seu agendamento.
            </p>
        </div>

        {{-- Formulário --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('agendamento.save', $service_option->id) }}"
                  method="POST"
                  class="space-y-6">

                @csrf

                {{-- Serviço selecionado --}}
                <div class="flex items-center justify-between gap-4 rounded-xl bg-navy-900 p-4 text-white">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-navy-200">Opção selecionada</p>

                        <p class="mt-0.5 font-bold">
                            {{ $service_option->name }}
                        </p>
                    </div>

                    @if ($service_option->pricing_type === 'fixed')
                        <p class="shrink-0 rounded-lg bg-amber-400 px-3 py-1.5 font-extrabold text-navy-950">
                            R$ {{ number_format($service_option->price, 2, ',', '.') }}
                        </p>
                    @else
                        <p class="shrink-0 text-sm font-semibold text-navy-100">
                            Preço sob orçamento
                        </p>
                    @endif
                </div>

                {{-- Data e horário --}}
                <div>
                    <x-input-label for="appointment_at" value="Data e horário" />

                    <x-text-input
                        type="datetime-local"
                        id="appointment_at"
                        name="appointment_at"
                        value="{{ old('appointment_at') }}"
                        required
                    />

                    @error('appointment_at')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Descrição --}}
                <div>
                    <x-input-label for="description_appointment">
                        Descrição <span class="font-normal text-slate-500">(opcional)</span>
                    </x-input-label>

                    <textarea
                        id="description_appointment"
                        name="description_appointment"
                        rows="4"
                        maxlength="100"
                        placeholder="Conte algum detalhe importante sobre o serviço..."
                        class="block w-full rounded-lg border-slate-300 px-4 py-3 text-sm text-charcoal shadow-sm placeholder:text-slate-400 transition focus:border-navy-600 focus:ring-2 focus:ring-amber-400/60"
                    >{{ old('description_appointment') }}</textarea>

                    @error('description_appointment')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1.5 text-sm text-slate-500">
                        Máximo de 100 caracteres.
                    </p>
                </div>

                {{-- Botões --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ url()->previous() }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-5 text-sm font-semibold text-charcoal transition hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2"
                    >
                        Voltar
                    </a>

                    <x-primary-button>
                        <x-icon name="check" class="h-4 w-4" />
                        Confirmar agendamento
                    </x-primary-button>
                </div>

            </form>
        </div>

        <p class="mt-6 flex items-center justify-center gap-2 text-center text-sm text-slate-500">
            <x-icon name="clock" class="h-4 w-4" />
            Sua solicitação ficará pendente até a confirmação da equipe.
        </p>

    </div>
</x-app-layout>
