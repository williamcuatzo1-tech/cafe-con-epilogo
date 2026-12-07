<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Mis pedidos</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($orders->isEmpty())
            <div class="bg-white rounded-2xl border border-crema-200 p-12 text-center">
                <p class="text-cafe-500 mb-6">Todavía no tienes pedidos.</p>
                <a href="{{ route('catalog') }}" class="rounded-full bg-terracota hover:bg-terracota-600 text-white px-6 py-3 font-semibold">Ver catálogo</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <a href="{{ route('orders.show', $order) }}"
                       class="block bg-white rounded-2xl border border-crema-200 p-5 hover:shadow-md transition">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="font-mono font-bold text-lg">{{ $order->order_number }}</div>
                                <div class="text-sm text-cafe-500">
                                    {{ $order->created_at->format('d/m/Y H:i') }} &middot; {{ $order->items_count }} producto(s)
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                @include('partials.order-status', ['order' => $order])
                                <span class="font-bold text-terracota-600">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-app-layout>