<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="WB Soluções Elétricas: instalações, manutenção e projetos elétricos com segurança e qualidade.">

    <title>WB Soluções Elétricas | Serviços Elétricos</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-charcoal antialiased">

    <!-- CABEÇALHO -->
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-navy-900/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">

            <x-brand dark />

            <nav class="hidden items-center gap-1 md:flex" aria-label="Principal">
                <a href="#inicio" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-100 transition hover:bg-white/5 hover:text-white">Início</a>
                <a href="#servicos" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-100 transition hover:bg-white/5 hover:text-white">Serviços</a>
                <a href="#sobre" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-100 transition hover:bg-white/5 hover:text-white">Sobre</a>
                <a href="#contato" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-100 transition hover:bg-white/5 hover:text-white">Contato</a>
            </nav>

            <div class="flex items-center gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-amber-400 px-4 text-sm font-bold text-navy-950 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Painel
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="hidden min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-white transition hover:bg-white/10 sm:inline-flex">
                            Entrar
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex min-h-11 items-center rounded-lg bg-amber-400 px-4 text-sm font-bold text-navy-950 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                Cadastrar
                            </a>
                        @endif
                    @endauth
                @endif

                <button @click="open = ! open" :aria-expanded="open" aria-label="Abrir menu"
                        class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-lg text-white transition hover:bg-white/10 md:hidden">
                    <x-icon name="menu" class="h-6 w-6" x-show="! open" />
                    <x-icon name="x" class="h-6 w-6" x-show="open" x-cloak />
                </button>
            </div>
        </div>

        <nav x-show="open" x-cloak @click="open = false" class="border-t border-white/10 px-4 pb-4 md:hidden" aria-label="Menu móvel">
            <a href="#inicio" class="block rounded-lg px-3 py-3 font-medium text-navy-100 hover:bg-white/5">Início</a>
            <a href="#servicos" class="block rounded-lg px-3 py-3 font-medium text-navy-100 hover:bg-white/5">Serviços</a>
            <a href="#sobre" class="block rounded-lg px-3 py-3 font-medium text-navy-100 hover:bg-white/5">Sobre</a>
            <a href="#contato" class="block rounded-lg px-3 py-3 font-medium text-navy-100 hover:bg-white/5">Contato</a>
            @guest
                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-3 font-semibold text-amber-400 hover:bg-white/5 sm:hidden">Entrar</a>
            @endguest
        </nav>
    </header>

    <main>
        <!-- APRESENTAÇÃO -->
        <section id="inicio" class="relative overflow-hidden bg-navy-900 text-white">
            <div aria-hidden="true" class="pointer-events-none absolute -right-40 -top-40 h-[32rem] w-[32rem] rounded-full border-[56px] border-amber-400/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 left-1/3 h-96 w-96 rounded-full bg-navy-600/30 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 md:grid-cols-2 md:py-28 lg:px-8">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-400">
                        <x-icon name="bolt" class="h-3.5 w-3.5" />
                        Soluções em engenharia elétrica
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
                        Energia e segurança para o seu
                        <span class="text-amber-400">projeto.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-navy-200">
                        Serviços elétricos e elaboração de projetos com foco
                        em qualidade, segurança e eficiência.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#servicos"
                           class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-amber-400 px-6 font-bold text-navy-950 shadow-lg shadow-amber-400/20 transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Conhecer serviços
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>

                        <a href="#contato"
                           class="inline-flex min-h-12 items-center justify-center rounded-lg border border-white/25 px-6 font-bold text-white transition hover:border-amber-400 hover:text-amber-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Entre em contato
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 rounded-2xl bg-white p-6 text-charcoal shadow-2xl shadow-navy-950/40">
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-400 text-navy-950">
                                <x-icon name="shield" class="h-6 w-6" />
                            </span>
                            <div>
                                <p class="text-lg font-bold text-navy-900">Tecnologia e confiança</p>
                                <p class="text-sm text-slate-600">Soluções pensadas para cada necessidade.</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <x-icon name="clock" class="h-6 w-6 text-amber-400" />
                        <p class="mt-3 font-bold">Agendamento online</p>
                        <p class="mt-1 text-sm text-navy-200">Escolha data e horário.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                        <x-icon name="wrench" class="h-6 w-6 text-amber-400" />
                        <p class="mt-3 font-bold">Equipe qualificada</p>
                        <p class="mt-1 text-sm text-navy-200">Profissionais experientes.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVIÇOS -->
        <section id="servicos" class="scroll-mt-16 bg-slate-50 px-4 py-20 sm:px-6 md:py-24 lg:px-8">
            <div class="mx-auto max-w-7xl">

                <div class="mx-auto mb-14 max-w-2xl text-center">
                    <span class="text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
                        O que fazemos
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
                        Nossos serviços
                    </h2>

                    <p class="mt-4 text-slate-600">
                        Conheça as soluções que oferecemos para seu projeto.
                    </p>
                </div>

                <div class="space-y-8">
                    @foreach ($categories as $category)
                        <article class="grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm md:grid-cols-2">

                            {{-- Texto da categoria --}}
                            <div class="flex flex-col justify-center gap-5 p-8 md:p-12 {{ $loop->even ? 'md:order-2' : '' }}">
                                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-navy-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-navy-700">
                                    <x-icon name="bolt" class="h-3.5 w-3.5 text-amber-500" />
                                    WB Soluções Elétricas
                                </span>

                                <h3 class="text-3xl font-extrabold tracking-tight text-navy-900 md:text-4xl">
                                    {{ $category->name }}
                                </h3>

                                <p class="text-lg leading-relaxed text-slate-600">
                                    {{ $category->description }}
                                </p>

                                <a href="{{ route('service.show', $category->slug) }}"
                                   class="inline-flex min-h-12 w-fit items-center gap-2 rounded-lg bg-navy-900 px-6 font-bold text-white transition hover:bg-amber-400 hover:text-navy-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2">
                                    Contrate aqui
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>

                            {{-- Imagem da categoria --}}
                            <div class="relative min-h-64 bg-navy-100 {{ $loop->even ? 'md:order-1' : '' }}">
                                @if ($category->slug === 'eletrica')
                                    <img
                                        src="{{ asset('images/banners/eletrica.jpg') }}"
                                        alt="Serviços elétricos"
                                        loading="lazy"
                                        class="absolute inset-0 h-full w-full object-cover"
                                    >
                                @elseif ($category->slug === 'hidraulica')
                                    <img
                                        src="{{ asset('images/banners/hidraulica.jpg') }}"
                                        alt="Serviços hidráulicos"
                                        loading="lazy"
                                        class="absolute inset-0 h-full w-full object-cover"
                                    >
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <x-icon name="bolt" class="h-20 w-20 text-navy-300" />
                                    </div>
                                @endif
                            </div>

                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SOBRE -->
        <section id="sobre" class="scroll-mt-16 bg-white px-4 py-20 sm:px-6 md:py-24 lg:px-8">
            <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">
                <div>
                    <span class="text-sm font-bold uppercase tracking-[0.16em] text-amber-700">
                        Sobre a empresa
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
                        Compromisso com cada projeto
                    </h2>

                    <p class="mt-6 text-lg leading-relaxed text-slate-600">
                        Nosso objetivo é oferecer soluções em serviços e projetos
                        elétricos com atenção às necessidades de cada cliente,
                        priorizando qualidade, planejamento e segurança.
                    </p>
                </div>

                <ul class="grid gap-4 sm:grid-cols-2">
                    @foreach ([['shield', 'Segurança', 'Instalações dentro das normas técnicas.'], ['star', 'Qualidade', 'Materiais e acabamento de primeira.'], ['clipboard', 'Planejamento', 'Orçamento claro antes de começar.'], ['clock', 'Pontualidade', 'Respeito ao horário agendado.']] as [$icon, $title, $text])
                        <li class="rounded-2xl border border-slate-200 p-6 transition hover:border-navy-300 hover:shadow-md">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-navy-900 text-amber-400">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <p class="mt-4 font-bold text-navy-900">{{ $title }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- CONTATO -->
        <section id="contato" class="scroll-mt-16 px-4 pb-20 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 rounded-3xl bg-amber-400 p-8 sm:p-12 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-3xl font-extrabold tracking-tight text-navy-950 sm:text-4xl">
                        Vamos conversar sobre seu projeto?
                    </h2>

                    <p class="mt-3 text-lg text-navy-900">
                        Entre em contato para consultar os serviços e solicitar um orçamento.
                    </p>
                </div>

                <a href="mailto:contato@exemplo.com"
                   class="inline-flex min-h-12 shrink-0 items-center gap-2 rounded-lg bg-navy-900 px-7 font-bold text-white transition hover:bg-navy-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-900 focus-visible:ring-offset-2 focus-visible:ring-offset-amber-400">
                    <x-icon name="mail" class="h-5 w-5" />
                    Entrar em contato
                </a>
            </div>
        </section>
    </main>

    <x-site-footer />

</body>
</html>
