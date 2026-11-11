@props(['dark' => false, 'href' => '/'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400']) }}>
    <x-application-logo class="h-9 w-9" />
    <span class="flex flex-col leading-none">
        <span class="text-lg font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-navy-900' }}">WB</span>
        <span class="text-[11px] font-semibold uppercase tracking-[0.14em] {{ $dark ? 'text-amber-400' : 'text-navy-600' }}">Soluções Elétricas</span>
    </span>
</a>
