<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-3xl font-bold">Tu carrito</h2>
        <p class="text-sm text-cafe-500 mt-1">Revisa tus productos antes de confirmar.</p>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('partials.checkout-steps', ['step' => 1])

        @if ($items->isEmpty())
            <div class="card text-center py-16 px-6">
                <div class="mx-auto h-24 w-24 rounded-full bg-crema-100 flex items-center justify-center text-5xl">{!! \App\Support\Icon::svg('coffee') !!}</div>
                <h3 class="font-display text-2xl font-bold mt-6">Tu carrito está vacío</h3>
                <p class="text-cafe-500 mt-2">Encuentra tu próxima lectura y el café perfecto para acompañarla.</p>
                <a href="{{ route('catalog') }}" class="btn-primary mt-6">Explorar catálogo</a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($items as $item)
                        <div class="card p-4 sm:p-5 flex items-center gap-4 animate-fade-up" style="animation-delay: {{ $loop->index * 60 }}ms">
                            <div class="h-20 w-16 sm:h-24 sm:w-20 rounded-2xl overflow-hidden shrink-0 flex items-center justify-center text-3xl
                                {{ $item->type === 'book' ? 'bg-gradient-to-br from-cafe-700 to-cafe-900' : 'bg-gradient-to-br from-crema-100 to-cafe-100' }}">
                                @if ($item->product->image)
                                    <img src="{{ asset('storage/'.$item->product->image) }}" class="h-full w-full object-cover">
                                @else
                                    {!! $item->type === 'book' ? \App\Support\Icon::svg('book-open') : \App\Support\Icon::svg('coffee') !!}
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-cafe-500 font-semibold">{{ $item->type === 'book' ? 'Libro' : 'Café' }}</p>
                                <h3 class="font-display text-lg font-bold truncate">{{ $item->name }}</h3>
                                @if ($item->options_text)<p class="text-xs text-cafe-500 leading-relaxed">{{ $item->options_text }}</p>@endif
                                <p class="text-sm text-cafe-500">${{ number_format($item->price, 2) }} c/u</p>
                            </div>

                            <div class="flex items-center rounded-full border border-crema-200 bg-crema">
                                <form method="POST" action="{{ route('cart.update', $item->key) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                    <button class="h-9 w-9 rounded-full hover:bg-crema-200 font-bold text-lg" title="Quitar uno">&minus;</button>
                                </form>
                                <span class="w-8 text-center font-semibold">{{ $item->quantity }}</span>
                                <form method="POST" action="{{ route('cart.update', $item->key) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button @disabled($item->quantity >= $item->product->stock)
                                            class="h-9 w-9 rounded-full hover:bg-crema-200 font-bold text-lg disabled:opacity-30" title="Agregar uno">+</button>
                                </form>
                            </div>

                            <div class="hidden sm:block w-28 text-right">
                                <p class="font-bold text-lg">${{ number_format($item->subtotal, 2) }}</p>
                            </div>

                            <form method="POST" action="{{ route('cart.remove', $item->key) }}">
                                @csrf @method('DELETE')
                                <button class="h-9 w-9 rounded-full text-cafe-300 hover:text-red-600 hover:bg-red-50 transition" title="Quitar">
                                    <svg class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5h6v2m-7 0 1 12h6l1-12"/></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach

                    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-cafe-700 hover:text-terracota-600">
                        &larr; Seguir comprando
                    </a>
                </div>

                <aside class="card p-6 h-fit lg:sticky lg:top-24">
                    <h3 class="font-display text-xl font-bold">Resumen</h3>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-cafe-500">Productos</dt>
                            <dd>{{ $items->sum('quantity') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-cafe-500">Subtotal</dt>
                            <dd>${{ number_format($total, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-cafe-500">Entrega</dt>
                            <dd class="font-semibold text-salvia-800">Recoger en tienda &middot; Gratis</dd>
                        </div>
                    </dl>
                    <div class="mt-5 pt-5 border-t border-crema-200 flex items-baseline justify-between">
                        <span class="font-semibold">Total</span>
                        <span class="text-3xl font-bold">${{ number_format($total, 2) }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full mt-6 !py-3">Continuar &rarr;</a>
                    <p class="mt-4 text-xs text-center text-cafe-500">{!! \App\Support\Icon::svg('lock') !!} Podrás pagar con tarjeta o en tienda.</p>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>