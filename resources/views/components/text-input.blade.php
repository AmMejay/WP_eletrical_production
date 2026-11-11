@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-lg border-slate-300 bg-white px-4 py-3 text-sm text-charcoal shadow-sm placeholder:text-slate-400 transition focus:border-navy-600 focus:ring-2 focus:ring-amber-400/60 disabled:bg-slate-100 disabled:text-slate-500']) }}>
