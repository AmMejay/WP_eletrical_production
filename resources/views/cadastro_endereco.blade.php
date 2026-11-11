<x-app-layout>
    <x-slot name="title">Cadastrar endereço</x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 md:py-14">

        <div class="mb-8">
            <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
                <x-icon name="map-pin" class="h-4 w-4" />
                Etapa 1 de 2
            </p>

            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-navy-900">
                Cadastrar endereço
            </h1>

            <p class="mt-2 text-slate-600">
                Informe o endereço onde o serviço será realizado.
            </p>

            <div class="mt-6 flex items-center gap-4 rounded-2xl bg-navy-900 p-4 text-white">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-navy-950">
                    <x-icon name="bolt" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-navy-200">
                        Serviço selecionado
                    </p>
                    <h2 class="text-lg font-bold">
                        {{ $services->name }}
                    </h2>
                </div>
            </div>
        </div>

        <form action="{{ route('address.store', $services->id) }}" method="POST"
              class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            @csrf

            <div>
                <x-input-label for="cep" value="CEP" />

                <x-text-input type="text" id="cep" name="cep"
                       value="{{ old('cep') }}"
                       placeholder="00000-000"
                       maxlength="9"
                       inputmode="numeric"
                       autocomplete="postal-code"
                       required />

                @error('cep')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <x-input-label for="street" value="Rua / Logradouro" />

                <x-text-input type="text" id="street" name="street"
                       value="{{ old('street') }}"
                       placeholder="Nome da rua"
                       autocomplete="address-line1"
                       required />

                @error('street')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <x-input-label for="city" value="Cidade" />

                    <x-text-input type="text" id="city" name="city"
                           value="{{ old('city') }}"
                           placeholder="Sua cidade"
                           autocomplete="address-level2"
                           required />

                    @error('city')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <x-input-label for="number" value="Número" />

                    <x-text-input type="text" id="number" name="number"
                           value="{{ old('number') }}"
                           placeholder="Ex.: 120 ou S/N"
                           required />

                    @error('number')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <x-input-label for="reference">
                    Ponto de referência
                    <span class="font-normal text-slate-500">(opcional)</span>
                </x-input-label>

                <textarea id="reference" name="reference" rows="3"
                          placeholder="Ex.: casa ao lado do mercado"
                          class="block w-full rounded-lg border-slate-300 px-4 py-3 text-sm text-charcoal shadow-sm placeholder:text-slate-400 transition focus:border-navy-600 focus:ring-2 focus:ring-amber-400/60">{{ old('reference') }}</textarea>

                @error('reference')
                    <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <x-secondary-button type="reset">
                    Limpar
                </x-secondary-button>

                <x-primary-button>
                    Salvar endereço
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-primary-button>
            </div>

        </form>
    </div>
</x-app-layout>
