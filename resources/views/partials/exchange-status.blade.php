@php
    $colors = [
        'solicitado'     => 'bg-amber-100 text-amber-800',
        'libro_recibido' => 'bg-terracota-100 text-terracota-600',
        'completado'     => 'bg-salvia-100 text-salvia-800',
        'cancelado'      => 'bg-red-100 text-red-700',
    ];
@endphp
<span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$exchange->status] ?? 'bg-gray-100 text-gray-600' }}">
    {{ $exchange->status_label }}
</span>