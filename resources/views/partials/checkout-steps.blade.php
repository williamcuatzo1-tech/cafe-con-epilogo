@php $steps = ['Carrito', 'Confirmar', 'Pago']; @endphp
<ol class="flex items-center gap-2 sm:gap-4 mb-8 text-sm">
    @foreach ($steps as $i => $label)
        @php $n = $i + 1; @endphp
        <li class="flex items-center gap-2 {{ $n <= $step ? 'text-cafe-900' : 'text-cafe-300' }}">
            <span class="h-9 w-9 rounded-full flex items-center justify-center font-bold transition
                {{ $n < $step ? 'bg-salvia-500 text-white' : ($n === $step ? 'bg-terracota text-white shadow-soft ring-4 ring-terracota-100' : 'bg-crema-200 text-cafe-500') }}">
                {!! $n < $step ? '&#10003;' : $n !!}
            </span>
            <span class="font-semibold hidden sm:inline">{{ $label }}</span>
        </li>
        @if (! $loop->last)
            <li class="flex-1 h-0.5 rounded-full {{ $n < $step ? 'bg-salvia-500' : 'bg-crema-200' }}"></li>
        @endif
    @endforeach
</ol>