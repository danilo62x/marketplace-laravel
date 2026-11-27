@props([
    'titleKey' => '',
    'subtitle' => null, // Alpine expression string for x-text, optional
])
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-heading" x-text="$t('{{ $titleKey }}')"></h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-muted" x-text="{{ $subtitle }}"></p>
        @endif
    </div>
    @isset($actions)
        <div class="flex items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
