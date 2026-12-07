@php
    $auto = $autoRefresh ?? true;
    $paid = (bool) $order->paid_at;
    $prep = $order->prep_status;
    $delivered = $order->status === 'entregado';
    $inStore = $order->status === 'pagar_en_tienda';

    $steps = [
        ['icon' => 'check', 'label' => 'Pedido recibido', 'done' => true, 'time' => $order->created_at, 'hint' => null],
        ['icon' => 'credit-card', 'label' => $paid ? 'Pagado' : ($inStore ? 'Pago en tienda' : 'Esperando pago'),
         'done' => $paid, 'time' => $order->paid_at, 'hint' => (! $paid && $inStore) ? 'Al recoger' : null],
        ['icon' => 'coffee', 'label' => 'Preparando', 'done' => in_array($prep, ['preparando', 'listo']) || $delivered, 'time' => $order->preparing_at, 'hint' => null],
        ['icon' => 'package', 'label' => 'Listo para recoger', 'done' => $prep === 'listo' || $delivered, 'time' => $order->ready_at, 'hint' => null],
        ['icon' => 'store', 'label' => 'Entregado', 'done' => $delivered, 'time' => $order->delivered_at, 'hint' => null],
    ];

    $current = null;
    foreach ($steps as $i => $s) {
        if (! $s['done'] && ! $s['hint']) {
            $current = $i;
            break;
        }
    }
@endphp

@if ($order->status === 'cancelado')
    <div class="rounded-3xl border border-red-200 bg-red-50 p-6 flex items-center gap-4">
        <span class="h-12 w-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center"><x-icon name="alert" class="h-6 w-6" /></span>
        <div>
            <p class="font-bold text-red-700">Este pedido fue cancelado</p>
            <p class="text-sm text-red-600">Si tienes dudas, acércate a la tienda con tu número de pedido.</p>
        </div>
    </div>
@else
    <div class="card p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
            <h3 class="font-display text-xl font-bold">Estado del pedido</h3>
            @if ($auto && ! $delivered)
                <span class="inline-flex items-center gap-2 text-xs text-cafe-500" x-data x-init="setTimeout(() => window.location.reload(), 30000)">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-salvia-500 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-salvia-500"></span>
                    </span>
                    Se actualiza solo
                </span>
            @endif
        </div>

        <ol class="grid grid-cols-5 gap-1 sm:gap-2">
            @foreach ($steps as $i => $s)
                @php
                    $isCurrent = $i === $current;
                    $isDeferred = ! $s['done'] && $s['hint'];
                    $circle = $s['done'] ? 'bg-salvia-500 text-white'
                        : ($isCurrent ? 'bg-terracota text-white ring-4 ring-terracota-100'
                        : ($isDeferred ? 'bg-oro-100 text-oro-600 ring-2 ring-oro' : 'bg-crema-200 text-cafe-300'));
                @endphp
                <li class="relative flex flex-col items-center text-center">
                    @if (! $loop->last)
                        <span class="absolute left-1/2 top-6 h-1 w-full -translate-y-1/2 rounded-full {{ $s['done'] ? 'bg-salvia-500' : 'bg-crema-200' }}"></span>
                    @endif
                    <span class="relative z-10 h-12 w-12 rounded-full flex items-center justify-center transition {{ $circle }} {{ $isCurrent ? 'animate-pulse' : '' }}">
                        <x-icon :name="$s['done'] ? 'check' : $s['icon']" class="h-5 w-5" />
                    </span>
                    <span class="mt-3 text-[11px] sm:text-sm font-semibold leading-tight {{ $s['done'] || $isCurrent ? 'text-cafe-900' : 'text-cafe-500' }}">{{ $s['label'] }}</span>
                    @if ($s['time'])
                        <span class="mt-0.5 text-[11px] text-cafe-500">{{ $s['time']->format('d/m H:i') }}</span>
                    @elseif ($s['hint'])
                        <span class="mt-0.5 text-[11px] font-semibold text-oro-600">{{ $s['hint'] }}</span>
                    @elseif ($isCurrent)
                        <span class="mt-0.5 text-[11px] font-semibold text-terracota-600">En curso</span>
                    @endif
                </li>
            @endforeach
        </ol>

        @if ($prep === 'listo' && ! $delivered)
            <div class="mt-8 rounded-2xl bg-gradient-to-r from-salvia-800 to-salvia-500 text-white p-5 flex items-center gap-4 shadow-lift">
                <span class="h-12 w-12 shrink-0 rounded-2xl bg-white/20 flex items-center justify-center"><x-icon name="package" class="h-6 w-6" /></span>
                <div>
                    <p class="font-bold text-lg">¡El pedido está listo para recoger!</p>
                    <p class="text-sm opacity-90">
                        Muestra el número <span class="font-mono font-bold">{{ $order->order_number }}</span> en la tienda.
                        @unless ($paid) Se pagan ${{ number_format($order->total, 2) }} en caja. @endunless
                    </p>
                </div>
            </div>
        @elseif ($prep === 'preparando')
            <div class="mt-8 rounded-2xl bg-crema-100 p-4 text-sm text-cafe-700 flex items-center gap-3">
                <x-icon name="coffee" class="h-5 w-5 text-terracota" /> El pedido se está preparando. Aquí aparecerá el aviso cuando esté listo.
            </div>
        @endif
    </div>
@endif