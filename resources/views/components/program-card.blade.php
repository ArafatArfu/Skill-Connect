@props(['icon' => null, 'title' => '', 'description' => '', 'color' => 'bg-blue-50 text-blue-600'])

<div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md">
    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full {{ $color }}">
        @if($icon)
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                {!! $icon !!}
            </svg>
        @endif
    </div>
    <h3 class="text-lg font-bold text-gray-900">{{ $title }}</h3>
    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $description }}</p>
    <a href="#" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-rose-600 hover:text-rose-700">
        Learn More
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
        </svg>
    </a>
</div>
