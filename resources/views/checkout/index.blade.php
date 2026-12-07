<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">Confirmar pedido</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('partials.checkout-steps', ['step' => 2])

        <form method="POST" action="{{ route('checkout.store') }}" x-data="{ method: '{{ old('payment_method', 'tarjeta') }}' }"
              class="grid lg:grid-cols-3 gap-6">
            @csrf

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-crema-200 p-6">
                    <h3 class="font-display text-lg font-bold mb-4">¿Cómo quieres pagar?</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <label class="cursor-pointer rounded-2xl border-2 p-5 transition"
                               :class="method === 'tarjeta' ? 'border-terracota bg-terracota-100/40' : 'border-crema-200'">
                            <input type="radio" name="payment_method" value="tarjeta" x-model="method" class="sr-only">
                            <div class="text-3xl">{!! \App\Support\Icon::svg('credit-card') !!}</div>
                            <div class="font-semibold mt-2">Pagar en línea</div>
                            <div class="text-sm text-cafe-500">Con tarjeta de crédito o débito.</div>
                        </label>
                        <label class="cursor-pointer rounded-2xl border-2 p-5 transition"
                               :class="method === 'tienda' ? 'border-terracota bg-terracota-100/40' : 'border-crema-200'">
                            <input type="radio" name="payment_method" value="tienda" x-model="method" class="sr-only">
                            <div class="text-3xl">{!! \App\Support\Icon::svg('store') !!}</div>
                            <div class="font-semibold mt-2">Pagar en tienda</div>
                            <div class="text-sm text-cafe-500">Te damos un número de pedido para pagar al recoger.</div>
                        </label>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-crema-200 p-6">
                    <label class="block">
                        <span class="font-semibold">Notas para tu pedido (opcional)</span>
                        <textarea name="notes" rows="3" placeholder="Ej. Café sin azúcar, paso a recoger a las 5pm..."
                                  class="mt-2 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota">{{ old('notes') }}</textarea>
                    </label>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-crema-200 p-6 h-fit">
                <h3 class="font-display text-lg font-bold mb-4">Tu pedido</h3>
                <ul class="space-y-2 text-sm">
                    @foreach ($items as $item)
                        <li class="flex justify-between gap-2">
                            <span>{{ $item->quantity }} &times; {{ $item->name }}@if ($item->options_text)<span class="block text-xs text-cafe-500">{{ $item->options_text }}</span>@endif</span>
                            <span>${{ number_format($item->subtotal, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="border-t border-crema-200 mt-4 pt-4 flex justify-between text-lg">
                    <span>Total</span>
                    <span class="font-bold text-terracota-600">${{ number_format($total, 2) }}</span>
                </div>
                <button class="mt-6 w-full rounded-full bg-terracota hover:bg-terracota-600 text-white py-3 font-semibold">
                    <span x-text="method === 'tarjeta' ? 'Continuar al pago' : 'Confirmar pedido'"></span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>