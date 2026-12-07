<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-2xl font-bold">Detalle del pedido</h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-cafe-500 hover:underline">&larr; Mis pedidos</a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="bg-white rounded-2xl border border-crema-200 p-6 text-center">
            <p class="text-sm text-cafe-500">Número de pedido</p>
            <p class="font-mono text-3xl sm:text-4xl font-bold tracking-wider my-2">{{ $order->order_number }}</p>
            @include('partials.order-status', ['order' => $order])

            @if ($order->status === 'pagar_en_tienda')
                <p class="mt-4 text-cafe-700">Muestra este número en caja para pagar y recoger tu pedido.</p>
            @elseif ($order->status === 'pendiente')
                <a href="{{ route('checkout.payment', $order) }}"
                   class="mt-4 inline-block rounded-full bg-terracota hover:bg-terracota-600 text-white px-6 py-2 font-semibold">Pagar ahora</a>
            @elseif ($order->status === 'pagado')
                <p class="mt-4 text-cafe-700">Tu pedido está pagado. Muestra este número al recogerlo.</p>
            @endif
        </div>

        @include('partials.order-tracker', ['order' => $order])

        <div class="bg-white rounded-2xl border border-crema-200 overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-crema-100 text-cafe-700 text-left">
                    <tr>
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3 text-center">Cantidad</th>
                        <th class="px-4 py-3 text-right">Precio</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-crema-200">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->product_name }}@if ($item->options_text)<span class="block text-xs text-cafe-500">{{ $item->options_text }}</span>@endif</td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-crema-100">
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">Total</td>
                        <td class="px-4 py-3 text-right font-bold text-terracota-600">${{ number_format($order->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="bg-white rounded-2xl border border-crema-200 p-6 grid sm:grid-cols-2 gap-4 text-sm">
            <div><span class="text-cafe-500">Fecha:</span> {{ $order->created_at->format('d/m/Y H:i') }}</div>
            <div><span class="text-cafe-500">Método de pago:</span> {{ $order->payment_method === 'tarjeta' ? 'Tarjeta en línea' : 'En tienda' }}</div>
            @if ($order->card_last4)
                <div><span class="text-cafe-500">Tarjeta:</span> **** {{ $order->card_last4 }}</div>
            @endif
            @if ($order->transaction_id)
                <div><span class="text-cafe-500">Transacción:</span> <span class="font-mono">{{ $order->transaction_id }}</span></div>
            @endif
            @if ($order->paid_at)
                <div><span class="text-cafe-500">Pagado el:</span> {{ $order->paid_at->format('d/m/Y H:i') }}</div>
            @endif
            @if ($order->notes)
                <div class="sm:col-span-2"><span class="text-cafe-500">Notas:</span> {{ $order->notes }}</div>
            @endif
        </div>
    </div>
</x-app-layout>