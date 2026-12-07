@php
    $colors = [
        'pendiente'       => 'bg-amber-100 text-amber-800',
        'pagado'          => 'bg-salvia-100 text-salvia-800',
        'pagar_en_tienda' => 'bg-terracota-100 text-terracota-600',
        'preparando'      => 'bg-sky-100 text-sky-800',
        'listo'           => 'bg-salvia-500 text-white',
        'entregado'       => 'bg-cafe-100 text-cafe-700',
        'cancelado'       => 'bg-red-100 text-red-700',
    ];
@endphp
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$order->status_key] ?? 'bg-gray-100 text-gray-600' }}">
    @if ($order->status_key === 'listo')
        <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse"></span>
    @endif
    {{ $order->status_label }}
</span>