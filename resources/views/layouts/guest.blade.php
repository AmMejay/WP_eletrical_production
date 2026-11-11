<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' | ' : '' }}WB Soluções Elétricas</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-charcoal antialiased">
    <div class="flex min-h-screen">

        <!-- Painel institucional -->
        <aside class="relative hidden w-[44%] flex-col justify-between overflow-hidden bg-navy-900 p-12 text-white lg:flex xl:p-16">
            <div aria-hidden="true" class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full border-[40px] border-amber-400/10"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-40 -left-20 h-96 w-96 rounded-full bg-navy-700/40 blur-3xl"></div>

            <x-brand dark class="relative" />

            <div class="relative max-w-md">
                @isset($aside)
                    {{ $aside }}
                @else
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/15 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-400">
                        <x-icon name="bolt" class="h-3.5 w-3.5" />
                        Área do cliente
                    </span>
                    <h1 class="mt-6 text-4xl font-extrabold leading-tight xl:text-5xl">
                        Energia segura para sua casa e seu negócio.
                    </h1>
                    <p class="mt-5 leading-relaxed text-navy-200">
                        Agende serviços elétricos com profissionais qualificados e acompanhe tudo em um só lugar.
                    </p>
                @endisset
            </div>

            <ul class="relative grid gap-3 text-sm text-navy-100">
                <li class="flex items-center gap-3"><x-icon name="shield" class="h-5 w-5 text-amber-400" /> Serviços conforme normas técnicas</li>
                <li class="flex items-center gap-3"><x-icon name="clock" class="h-5 w-5 text-amber-400" /> Agendamento rápido e transparente</li>
                <li class="flex items-center gap-3"><x-icon name="wrench" class="h-5 w-5 text-amber-400" /> Eletricistas qualificados</li>
            </ul>
        </aside>

        <!-- Conteúdo -->
        <div class="flex flex-1 flex-col">
            <header class="flex items-center justify-between px-4 py-5 sm:px-8">
                <x-brand class="lg:invisible" />
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-1.5 rounded-lg px-2 text-sm font-semibold text-navy-700 transition hover:text-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Voltar ao início
                </a>
            </header>

            <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-8">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </main>

            <footer class="px-4 py-5 text-center text-xs text-slate-500 sm:px-8">
                © {{ date('Y') }} WB Soluções Elétricas. Todos os direitos reservados.
            </footer>
        </div>
    </div>
</body>
</html>
