@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800']) }}>
        <x-icon name="check" class="mt-0.5 h-4 w-4" />
        <span>{{ $status }}</span>
    </div>
@endif
