<x-app-layout>
    <div id="confetti" class="pointer-events-none fixed inset-0 z-50 overflow-hidden print:hidden"></div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const box = document.getElementById('confetti');
            const colors = ['#C97B4A', '#F2B33D', '#8A9A5B', '#6F4E37', '#EBC3A6'];
            for (let i = 0; i < 90; i++) {
                const s = document.createElement('span');
                const size = 6 + Math.random() * 7;
                s.style.cssText = `position:absolute;top:-20px;left:${Math.random() * 100}%;width:${size}px;height:${size * 0.6}px;background:${colors[i % colors.length]};border-radius:2px;`;
                box.appendChild(s);
                s.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                    { transform: `translateY(${window.innerHeight + 40}px) rotate(${Math.random() * 720}deg)`, opacity: 0.8 },
                ], { duration: 2500 + Math.random() * 2000, delay: Math.random() * 600, easing: 'cubic-bezier(.2,.6,.4,1)', fill: 'forwards' });
            }
            setTimeout(() => box.remove(), 6000);
        });
    </script>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="card overflow-hidden animate-fade-up">
            <div class="relative bg-gradient-to-br from-salvia-800 to-salvia-500 px-8 py-10 text-center text-white">
                <div class="mx-auto h-20 w-20 rounded-full bg-white text-salvia-800 flex items-center justify-center shadow-lift ring-8 ring-white/20">
                    <x-icon name="check" class="h-10 w-10" />
                </div>
                <h1 class="mt-5 font-display text-4xl font-bold">¡Pago aprobado!</h1>
                <p class="mt-2 text-white/85">Gracias por tu compra. Tu pedido ya está en camino a la barra.</p>
                <p class="mt-6 font-display text-5xl font-bold">${{ number_format($order->total, 2) }}</p>
                @if ($msi > 1)
                    <p class="mt-1 text-sm text-white/85">{{ $msi }} meses sin intereses de ${{ number_format($order->total / $msi, 2) }}</p>
                @endif
            </div>

            <div class="p-8 space-y-8">
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-2xl bg-crema-100 p-4">
                        <p class="text-xs uppercase tracking-wider text-cafe-500">Número de pedido</p>
                        <p class="mt-1 font-mono text-xl font-bold">{{ $order->order_number }}</p>
                    </div>
                    <div class="rounded-2xl bg-crema-100 p-4">
                        <p class="text-xs uppercase tracking-wider text-cafe-500">Transacción</p>
                        <p class="mt-1 font-mono text-xl font-bold">{{ $order->transaction_id }}</p>
                    </div>
                    <div class="rounded-2xl bg-crema-100 p-4">
                        <p class="text-xs uppercase tracking-wider text-cafe-500">Método de pago</p>
                        <p class="mt-1 font-semibold">{{ $brand }} terminación {{ $order->card_last4 }}</p>
                    </div>
                    <div class="rounded-2xl bg-crema-100 p-4">
                        <p class="text-xs uppercase tracking-wider text-cafe-500">Fecha</p>
                        <p class="mt-1 font-semibold">{{ $order->paid_at->locale('es')->isoFormat('D [de] MMMM YYYY, h:mm a') }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-display text-lg font-bold mb-3">Tu pedido</h3>
                    <ul class="divide-y divide-crema-200 text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between gap-3 py-3">
                                <div>
                                    <p class="font-medium">{{ $item->quantity }} &times; {{ $item->product_name }}</p>
                                    @if ($item->options_text)
                                        <p class="text-xs text-cafe-500">{{ $item->options_text }}</p>
                                    @endif
                                </div>
                                <span class="font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl border border-salvia-500/30 bg-salvia-100 p-4 text-sm text-salvia-800 flex items-start gap-3">
                    <x-icon name="store" class="h-5 w-5 shrink-0 mt-0.5" />
                    <p>Muestra tu número de pedido en la tienda para recogerlo. Puedes seguir su preparación en <span class="font-semibold">Mis pedidos</span>.</p>
                </div>

                <div class="flex flex-wrap gap-3 print:hidden">
                    <a href="{{ route('orders.show', $order) }}" class="btn-primary flex-1">
                        <x-icon name="package" class="h-5 w-5" /> Seguir mi pedido
                    </a>
                    <button type="button" onclick="window.print()" class="btn-secondary">
                        <x-icon name="download" class="h-5 w-5" /> Imprimir comprobante
                    </button>
                    <a href="{{ route('catalog') }}" class="btn-secondary">Seguir comprando</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>