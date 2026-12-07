@auth
    @if (auth()->user()->isAdmin())
        <a href="{{ $type === 'book' ? route('admin.books.edit', $product) : route('admin.coffees.edit', $product) }}"
           class="btn-secondary mt-4 w-full !py-2 text-sm">
            <x-icon name="pencil" class="h-4 w-4" /> Editar producto
        </a>

    @elseif ($type === 'coffee')
        @php $drink = config('drinks'); @endphp
        <div class="mt-4"
             x-data="{ open: false, base: {{ (float) $product->price }}, cfg: @js($drink),
                       size: 'chico', temp: 'caliente', milk: 'entera', sugar: 'normal', extras: [], qty: 1,
                       get unit() {
                           let p = this.base + this.cfg.sizes[this.size].price + this.cfg.temperatures[this.temp].price + this.cfg.milks[this.milk].price;
                           this.extras.forEach(e => p += this.cfg.extras[e].price);
                           return p;
                       },
                       money(v) { return '$' + v.toFixed(2) } }">
            <button type="button" @click="open = true" @disabled($product->stock < 1)
                    class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-cafe-900 text-crema py-2.5 text-sm font-semibold transition hover:bg-terracota disabled:opacity-40 disabled:cursor-not-allowed">
                <x-icon name="sparkles" class="h-4 w-4" />
                {{ $product->stock < 1 ? 'Agotado' : 'Personalizar y agregar' }}
            </button>

            <template x-teleport="body">
                <div x-show="open" x-cloak x-transition.opacity @click.self="open = false" @keydown.escape.window="open = false"
                     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-cafe-900/60 backdrop-blur-sm sm:p-6">
                    <div x-show="open" x-transition.scale.95
                         class="w-full sm:max-w-4xl max-h-[94vh] overflow-y-auto rounded-t-[2rem] sm:rounded-[2rem] bg-white shadow-lift">
                        <form method="POST" action="{{ route('cart.add') }}" class="grid md:grid-cols-[1fr_1.35fr]">
                            @csrf
                            <input type="hidden" name="type" value="coffee">
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" :value="qty">

                            {{-- Imagen y resumen --}}
                            <div class="relative min-h-[15rem] bg-cafe-900 text-crema flex flex-col justify-end p-6 md:rounded-l-[2rem] overflow-hidden">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" class="absolute inset-0 h-full w-full object-cover">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-cafe-900 via-cafe-900/60 to-transparent"></div>
                                <div class="relative">
                                    @if ($product->origin)
                                        <p class="inline-flex items-center gap-1 text-xs uppercase tracking-[0.3em] text-crema/80"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $product->origin }}</p>
                                    @endif
                                    <h3 class="mt-2 font-display text-4xl font-bold uppercase text-oro leading-none">{{ $product->name }}</h3>
                                    <p class="mt-3 text-sm text-crema/85">{{ $product->description }}</p>
                                    <div class="mt-6 flex items-end justify-between">
                                        <div>
                                            <p class="text-xs uppercase tracking-wider text-crema/60">Precio por bebida</p>
                                            <p class="font-display text-4xl font-bold" x-text="money(unit)"></p>
                                        </div>
                                        <p class="text-xs text-crema/60">Desde ${{ number_format($product->price, 2) }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Opciones --}}
                            <div class="p-6 sm:p-8 space-y-6">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-display text-2xl font-bold">Personaliza tu bebida</h4>
                                    <button type="button" @click="open = false" class="h-9 w-9 rounded-full hover:bg-crema-100 text-cafe-500 text-2xl leading-none">&times;</button>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold mb-2">Tamaño</p>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach ($drink['sizes'] as $key => $s)
                                            <label class="cursor-pointer rounded-2xl border-2 p-3 text-center transition"
                                                   :class="size === '{{ $key }}' ? 'border-terracota bg-terracota-100/50' : 'border-crema-200 hover:border-cafe-300'">
                                                <input type="radio" name="options[size]" value="{{ $key }}" x-model="size" class="sr-only">
                                                <span class="flex h-10 items-end justify-center text-cafe-700">
                                                    <x-icon name="coffee" class="{{ ['h-6 w-6', 'h-8 w-8', 'h-10 w-10'][$loop->index] }}" />
                                                </span>
                                                <span class="block mt-1 font-semibold text-sm">{{ $s['label'] }}</span>
                                                <span class="block text-xs text-cafe-500">{{ $s['detail'] }}{{ $s['price'] ? ' · +$'.$s['price'] : '' }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm font-semibold mb-2">Temperatura</p>
                                        <div class="flex gap-2">
                                            @foreach ($drink['temperatures'] as $key => $t)
                                                <label class="flex-1 cursor-pointer rounded-full border px-3 py-2 text-center text-sm transition"
                                                       :class="temp === '{{ $key }}' ? 'bg-cafe-900 text-crema border-cafe-900' : 'bg-white border-crema-200 hover:border-cafe-300'">
                                                    <input type="radio" name="options[temp]" value="{{ $key }}" x-model="temp" class="sr-only">
                                                    {{ $t['label'] }}{{ $t['price'] ? ' +$'.$t['price'] : '' }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold mb-2">Azúcar</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($drink['sugar'] as $key => $label)
                                                <label class="cursor-pointer rounded-full border px-3 py-1.5 text-xs transition"
                                                       :class="sugar === '{{ $key }}' ? 'bg-cafe-900 text-crema border-cafe-900' : 'bg-white border-crema-200 hover:border-cafe-300'">
                                                    <input type="radio" name="options[sugar]" value="{{ $key }}" x-model="sugar" class="sr-only">
                                                    {{ $label }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold mb-2">Tipo de leche</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($drink['milks'] as $key => $mk)
                                            <label class="cursor-pointer rounded-full border px-4 py-2 text-sm transition"
                                                   :class="milk === '{{ $key }}' ? 'bg-cafe-900 text-crema border-cafe-900' : 'bg-white border-crema-200 hover:border-cafe-300'">
                                                <input type="radio" name="options[milk]" value="{{ $key }}" x-model="milk" class="sr-only">
                                                {{ $mk['label'] }}{{ $mk['price'] ? ' +$'.$mk['price'] : '' }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold mb-2">Extras</p>
                                    <div class="grid sm:grid-cols-2 gap-2">
                                        @foreach ($drink['extras'] as $key => $ex)
                                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border px-3 py-2.5 text-sm transition"
                                                   :class="extras.includes('{{ $key }}') ? 'border-terracota bg-terracota-100/40' : 'border-crema-200 hover:border-cafe-300'">
                                                <input type="checkbox" name="options[extras][]" value="{{ $key }}" x-model="extras" class="rounded">
                                                <span class="flex-1">{{ $ex['label'] }}</span>
                                                <span class="text-xs font-semibold text-cafe-500">{{ $ex['price'] ? '+$'.$ex['price'] : 'Gratis' }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2 border-t border-crema-200">
                                    <div class="flex items-center justify-center rounded-full border border-crema-200 bg-crema mt-4">
                                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="h-11 w-11 rounded-full hover:bg-crema-200 text-xl font-bold">&minus;</button>
                                        <span class="w-10 text-center font-bold text-lg" x-text="qty"></span>
                                        <button type="button" @click="qty = Math.min({{ max(1, min(20, (int) $product->stock)) }}, qty + 1)" class="h-11 w-11 rounded-full hover:bg-crema-200 text-xl font-bold">+</button>
                                    </div>
                                    <button class="btn-primary flex-1 !py-3.5 text-base mt-4">
                                        <x-icon name="shopping-cart" class="h-5 w-5" />
                                        Agregar &middot; <span x-text="money(unit * qty)"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </div>

    @else
        <form method="POST" action="{{ route('cart.add') }}" class="mt-4">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="id" value="{{ $product->id }}">
            <button @disabled($product->stock < 1)
                    class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-cafe-900 text-crema py-2.5 text-sm font-semibold transition hover:bg-terracota disabled:opacity-40 disabled:cursor-not-allowed">
                <x-icon name="plus" class="h-4 w-4" />
                {{ $product->stock < 1 ? 'Agotado' : 'Agregar al carrito' }}
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="btn-secondary mt-4 w-full !py-2 text-sm">Inicia sesión para pedir</a>
@endauth