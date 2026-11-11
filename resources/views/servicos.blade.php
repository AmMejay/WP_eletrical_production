<x-app-layout>
    <x-slot name="title">{{ $category->name }}</x-slot>

    <section class="bg-navy-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 md:py-16 lg:px-8">
            <a href="{{ route('welcome') }}#servicos" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-200 transition hover:text-amber-400">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Todas as categorias
            </a>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                {{ $category->name }}
            </h1>

            <p class="mt-3 max-w-2xl text-navy-200">
                Confira nossos serviços e encontre a solução ideal para você.
            </p>

            <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-3 py-1.5 text-sm font-semibold text-amber-400">
                <x-icon name="wrench" class="h-4 w-4" />
                {{ $services->count() }} serviços disponíveis
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <h2 class="mb-6 text-2xl font-bold text-navy-900">
            Nossos serviços
        </h2>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($services as $service)

                <a href="{{ route('service_detail.show', $service->slug) }}"
                   class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:border-navy-300 hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-navy-900 text-amber-400 transition group-hover:bg-amber-400 group-hover:text-navy-950">
                        <x-icon name="bolt" class="h-5 w-5" />
                    </span>

                    <h3 class="mt-5 text-xl font-bold text-navy-900">
                        {{ $service->name }}
                    </h3>

                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">
                        {{ $service->description ?? 'Entre em contato para saber mais sobre este serviço.' }}
                    </p>

                    <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-navy-700 group-hover:text-navy-900">
                        Saiba mais
                        <x-icon name="arrow-right" class="h-4 w-4 text-amber-500 transition group-hover:translate-x-1" />
                    </span>

                </a>

            @empty

                <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-300 bg-white p-10 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-navy-50 text-navy-600">
                        <x-icon name="wrench" class="h-6 w-6" />
                    </span>

                    <p class="mt-4 text-lg font-bold text-navy-900">
                        Nenhum serviço disponível
                    </p>

                    <p class="mt-2 text-slate-600">
                        Ainda não há serviços cadastrados nesta categoria.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>
