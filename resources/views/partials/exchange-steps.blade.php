@php
    $steps = [
        'solicitado'     => 'Solicitud registrada',
        'libro_recibido' => 'Libro recibido en tienda',
        'completado'     => 'Libro nuevo entregado',
    ];
    $current = array_search($exchange->status, array_keys($steps));
@endphp
@if ($exchange->status === 'cancelado')
    <div class="rounded-xl bg-red-50 text-red-700 px-4 py-3 text-sm text-center">Este intercambio fue cancelado.</div>
@else
    <ol class="flex items-start justify-between gap-2">
        @foreach ($steps as $key => $label)
            @php $done = $current !== false && $loop->index <= $current; @endphp
            <li class="flex-1 flex flex-col items-center text-center">
                <span class="h-10 w-10 rounded-full flex items-center justify-center font-bold {{ $done ? 'bg-salvia-500 text-white' : 'bg-crema-200 text-cafe-500' }}">
                    {!! $done ? '&#10003;' : $loop->iteration !!}
                </span>
                <span class="mt-2 text-xs {{ $done ? 'text-cafe-900 font-semibold' : 'text-cafe-500' }}">{{ $label }}</span>
            </li>
        @endforeach
    </ol>
@endif