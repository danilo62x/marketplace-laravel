@props([
    'rating' => 0,   // numeric literal or Alpine expression string
    'size' => 14,
    'count' => null, // optional reviews count (literal or expression)
])
{{-- rating may be a literal number (Blade) or an Alpine expression; we render
     via Alpine so it stays reactive when the underlying store changes. --}}
<span class="inline-flex items-center gap-1.5"
    x-data="{ get pct() { return Math.max(0, Math.min(100, ((({{ $rating }}) || 0) / 5) * 100)); } }">
    <span class="relative inline-block" style="width: {{ (int) $size * 5 }}px; height: {{ (int) $size }}px" aria-hidden="true">
        <span class="absolute inset-0 flex text-gray-300 dark:text-gray-600">
            @for ($i = 0; $i < 5; $i++)
                <x-icon name="star" :size="$size" stroke-width="0" class="fill-current" />
            @endfor
        </span>
        <span class="absolute inset-0 flex overflow-hidden text-warning-400" :style="`width: ${pct}%`">
            @for ($i = 0; $i < 5; $i++)
                <x-icon name="star" :size="$size" stroke-width="0" class="fill-current" />
            @endfor
        </span>
    </span>
    @if (!is_null($count))
        <span class="text-xs text-muted" x-text="`(${{{ $count }}})`"></span>
    @endif
</span>
