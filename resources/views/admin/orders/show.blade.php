<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-2xl font-bold">Pedido {{ $order->order_number }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-cafe-500 hover:underline">&larr; Todos los pedidos</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-crema-200 p-6 text-center">
                <p class="text-sm text-cafe-500">Número de pedido</p>
                <p class="font-mono text-3xl sm:text-4xl font-bold tracking-wider my-2">{{ $order->order_number }}</p>
                @include('partials.order-status', ['order' => $order])
                <p class="mt-4 text-3xl font-bold text-terracota-600">${{ number_format($order->total, 2) }}</p>
            </div>

            @include('partials.order-tracker', ['order' => $order, 'autoRefresh' => false])

            <div class="bg-white rounded-2xl border border-crema-200 overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-crema-100 text-cafe-700 text-left">
                        <tr>
                            <th class="px-4 py-3">Producto</th>
                            <th class="px-4 py-3 text-center">Cant.</th>
                            <th class="px-4 py-3 text-right">Precio</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-crema-200">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $item->product_name }}@if ($item->options_text)<span class="block text-xs text-cafe-500">{{ $item->options_text }}</span>@endif
                                    <span class="text-xs text-cafe-500">({{ class_basename($item->product_type) === 'Book' ? 'Libro' : 'Café' }})</span>
                                </td>
                                <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 text-right">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($order->notes)
                <div class="bg-white rounded-2xl border border-crema-200 p-5 text-sm">
                    <span class="font-semibold">Notas del cliente:</span> {{ $order->notes }}
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-crema-200 p-5 space-y-3">
                <h3 class="font-display text-lg font-bold">Acciones</h3>

                @if (in_array($order->status, ['pendiente', 'pagar_en_tienda']))
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="pagar">
                        <button class="w-full rounded-full bg-salvia-500 hover:bg-salvia-800 text-white py-3 font-semibold">
                            {!! \App\Support\Icon::svg('banknote') !!} Registrar pago en tienda
                        </button>
                    </form>
                @endif

                @if ($order->isActive() && ! $order->prep_status)
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="preparar">
                        <button class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-sky-600 hover:bg-sky-700 text-white py-3 font-semibold">
                            <x-icon name="coffee" class="h-5 w-5" /> Empezar a preparar
                        </button>
                    </form>
                @elseif ($order->isActive() && $order->prep_status === 'preparando')
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="listo">
                        <button class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-oro hover:bg-oro-600 text-cafe-900 py-3 font-bold">
                            <x-icon name="package" class="h-5 w-5" /> Marcar listo para recoger
                        </button>
                    </form>
                @endif

                @if ($order->status === 'pagado')
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="entregar">
                        <button class="w-full rounded-full bg-cafe-700 hover:bg-cafe-900 text-crema py-3 font-semibold">
                            {!! \App\Support\Icon::svg('package') !!} Marcar como entregado
                        </button>
                    </form>
                @endif

                @if (! in_array($order->status, ['entregado', 'cancelado']))
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                          onsubmit="return confirm('¿Cancelar este pedido? El stock se devolverá al inventario.')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="action" value="cancelar">
                        <button class="w-full rounded-full border border-red-300 text-red-600 hover:bg-red-50 py-2 text-sm font-semibold">
                            Cancelar pedido
                        </button>
                    </form>
                @else
                    <p class="text-sm text-cafe-500">Este pedido ya está {{ strtolower($order->status_label) }}; no hay acciones pendientes.</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-5 text-sm space-y-2">
                <h3 class="font-display text-lg font-bold mb-2">Cliente</h3>
                <div>{{ $order->user->name ?? 'Cliente eliminado' }}</div>
                <div class="text-cafe-500">{{ $order->user->email ?? '' }}</div>
                @if ($order->user?->phone)
                    <div class="text-cafe-500">{{ $order->user->phone }}</div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-5 text-sm space-y-2">
                <h3 class="font-display text-lg font-bold mb-2">Pago</h3>
                <div><span class="text-cafe-500">Fecha del pedido:</span> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                <div><span class="text-cafe-500">Método:</span> {{ $order->payment_method === 'tarjeta' ? 'Tarjeta en línea' : 'En tienda' }}</div>
                @if ($order->card_last4)
                    <div><span class="text-cafe-500">Tarjeta:</span> **** {{ $order->card_last4 }}</div>
                @endif
                @if ($order->transaction_id)
                    <div><span class="text-cafe-500">Transacción:</span> <span class="font-mono">{{ $order->transaction_id }}</span></div>
                @endif
                @if ($order->paid_at)
                    <div><span class="text-cafe-500">Pagado el:</span> {{ $order->paid_at->format('d/m/Y H:i') }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>