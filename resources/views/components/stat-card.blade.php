@props(['icon' => null, 'value' => '', 'label' => '', 'color' => 'bg-rose-100 text-rose-600'])

<div class="flex items-center gap-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md">
    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full {{ $color }}">
        @if($icon)
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                {!! $icon !!}
            </svg>
        @endif
    </div>
    <div>
        <p class="text-2xl font-bold text-rose-600">{{ $value }}</p>
        <p class="text-sm font-medium text-gray-600">{{ $label }}</p>
    </div>
</div>
