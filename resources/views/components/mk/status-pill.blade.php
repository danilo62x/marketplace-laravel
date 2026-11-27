@props([
    'kind' => 'order',  // order | seller | payout
    'status' => '',      // Alpine expression string evaluating to the status key
])
@php($map = [
    'order' => ['pago' => 'info', 'enviado' => 'warning', 'entregue' => 'success'],
    'seller' => ['ativo' => 'success', 'pendente' => 'warning', 'suspenso' => 'error'],
    'payout' => ['pendente' => 'warning', 'pago' => 'success'],
][$kind] ?? [])
@php($colorJs = json_encode($map))
<span x-data="{ map: {{ $colorJs }} }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': map[{{ $status }}] === 'info',
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': map[{{ $status }}] === 'success',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': map[{{ $status }}] === 'warning',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': map[{{ $status }}] === 'error',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-brand-500': map[{{ $status }}] === 'info',
            'bg-success-500': map[{{ $status }}] === 'success',
            'bg-warning-500': map[{{ $status }}] === 'warning',
            'bg-error-500': map[{{ $status }}] === 'error',
        }"></span>
    <span x-text="$t('status.{{ $kind }}.' + ({{ $status }}))"></span>
</span>
