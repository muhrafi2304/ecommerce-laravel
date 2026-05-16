{{-- Status Badge Component --}}
@props(['status'])

@php
    $statusConfig = [
        'pending' => ['bg' => 'bg-tertiary-fixed', 'text' => 'text-on-tertiary-fixed-variant', 'label' => 'Pending'],
        'paid' => ['bg' => 'bg-primary/10', 'text' => 'text-primary', 'label' => 'Paid'],
        'processing' => ['bg' => 'bg-tertiary-fixed', 'text' => 'text-on-tertiary-fixed', 'label' => 'Processing'],
        'shipped' => ['bg' => 'bg-surface-container-highest', 'text' => 'text-on-surface-variant', 'label' => 'Shipped'],
        'delivered' => ['bg' => 'bg-primary', 'text' => 'text-on-primary', 'label' => 'Delivered'],
        'cancelled' => ['bg' => 'bg-error', 'text' => 'text-on-error', 'label' => 'Cancelled'],
        'returned' => ['bg' => 'bg-secondary', 'text' => 'text-on-secondary', 'label' => 'Returned'],
    ];

    $config = $statusConfig[strtolower($status)] ?? $statusConfig['pending'];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded font-label-caps text-[11px] {{ $config['bg'] }} {{ $config['text'] }}">
    {{ $config['label'] }}
</span>
