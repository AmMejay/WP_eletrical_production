@php
    $isElectrician = Auth::user()->role === 'electrician';
    $panelRoute = $isElectrician ? 'dashboard.eletricista' : 'dashboard';
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-navy-900 shadow-lg shadow-navy-950/20">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <x-brand dark :href="route($panelRoute)" />

                <!-- Navigation Links -->
                <div class="hidden items-center gap-1 sm:flex">
                    <x-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')">
                        <x-icon name="home" class="h-4 w-4" />
                        Início
                    </x-nav-link>
                    <x-nav-link :href="route($panelRoute)" :active="request()->routeIs($panelRoute)">
                        <x-icon name="clipboard" class="h-4 w-4" />
                        {{ $isElectrician ? 'Painel do eletricista' : 'Meus agendamentos' }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-white transition duration-150 hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-400 text-sm font-bold uppercase text-navy-950">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <div>{{ Auth::user()->name }}</div>
                            <x-icon name="chevron-down" class="h-4 w-4 text-navy-200" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <x-icon name="user" class="h-4 w-4 text-navy-600" />
                            Meu perfil
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                <x-icon name="logout" class="h-4 w-4 text-navy-600" />
                                Sair
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" :aria-expanded="open" aria-label="Abrir menu" class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-lg text-navy-100 transition duration-150 hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 sm:hidden">
        <div class="space-y-1 py-2">
            <x-responsive-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')">
                <x-icon name="home" class="h-5 w-5" />
                Início
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route($panelRoute)" :active="request()->routeIs($panelRoute)">
                <x-icon name="clipboard" class="h-5 w-5" />
                {{ $isElectrician ? 'Painel do eletricista' : 'Meus agendamentos' }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-white/10 pb-3 pt-4">
            <div class="flex items-center gap-3 px-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-400 font-bold uppercase text-navy-950">
                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                </span>
                <div>
                    <div class="text-base font-semibold text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-navy-200">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    <x-icon name="user" class="h-5 w-5" />
                    Meu perfil
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <x-icon name="logout" class="h-5 w-5" />
                        Sair
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
