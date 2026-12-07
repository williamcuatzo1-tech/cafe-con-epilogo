@php
    $msiAllowed = (float) $order->total >= 300;
    $input = 'block w-full rounded-2xl border-crema-200 bg-crema/60 py-3 pl-12 pr-4 text-cafe-900 placeholder:text-cafe-300 transition focus:bg-white focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold flex items-center gap-3"><x-icon name="lock" class="h-7 w-7 text-salvia-500" /> Pago seguro</h2>
                <p class="text-sm text-cafe-500 mt-1">Pedido <span class="font-mono font-semibold text-cafe-900">{{ $order->order_number }}</span> &middot; Pasarela de pago simulada</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-cafe-500">
                <span class="rounded-md bg-[#1a1f71] px-2 py-1 font-bold italic text-white">VISA</span>
                <span class="rounded-md bg-[#2b2b2b] px-2 py-1 font-bold text-white">Mastercard</span>
                <span class="rounded-md bg-[#0b6e99] px-2 py-1 font-bold text-white">AMEX</span>
            </div>
        </div>
    </x-slot>

    <script>
        function paymentForm(cfg) {
            return {
                name: cfg.name || '', number: '', expiry: cfg.expiry || '', cvv: '', msi: '1',
                flipped: false, step: 'form', otp: '', otpError: '', errors: {}, processingStep: 0, seconds: 600,
                init() { setInterval(() => { if (this.seconds > 0) this.seconds-- }, 1000) },
                get timer() { const m = Math.floor(this.seconds / 60), s = this.seconds % 60; return m + ':' + String(s).padStart(2, '0') },
                get digits() { return this.number.replace(/\D/g, '') },
                get brand() {
                    const d = this.digits;
                    if (/^3[47]/.test(d)) return 'amex';
                    if (/^4/.test(d)) return 'visa';
                    if (/^(5[1-5]|2[2-7])/.test(d)) return 'mastercard';
                    return 'generic';
                },
                get brandLabel() { return { amex: 'AMEX', visa: 'VISA', mastercard: 'Mastercard', generic: '' }[this.brand] },
                get cardGradient() {
                    return {
                        visa: 'from-[#1a1f71] via-[#2b3a9f] to-[#0e1450]',
                        mastercard: 'from-[#3a3a3a] via-[#222222] to-[#111111]',
                        amex: 'from-[#0b6e99] via-[#1688b8] to-[#064e6e]',
                        generic: 'from-cafe-700 via-cafe-900 to-terracota-600',
                    }[this.brand];
                },
                get cvvLength() { return this.brand === 'amex' ? 4 : 3 },
                get displayNumber() {
                    if (!this.digits) return this.brand === 'amex' ? '#### ###### #####' : '#### #### #### ####';
                    return this.number;
                },
                formatNumber() {
                    const d = this.digits.slice(0, this.brand === 'amex' ? 15 : 16);
                    this.number = this.brand === 'amex'
                        ? [d.slice(0, 4), d.slice(4, 10), d.slice(10, 15)].filter(Boolean).join(' ')
                        : d.replace(/(.{4})/g, '$1 ').trim();
                    delete this.errors.number;
                },
                formatExpiry() { this.expiry = this.expiry.replace(/\D/g, '').slice(0, 4).replace(/^(\d{2})(\d)/, '$1/$2'); delete this.errors.expiry },
                luhn(d) {
                    let sum = 0, dbl = false;
                    for (let i = d.length - 1; i >= 0; i--) { let n = +d[i]; if (dbl) { n *= 2; if (n > 9) n -= 9 } sum += n; dbl = !dbl }
                    return sum % 10 === 0;
                },
                validate() {
                    const e = {};
                    if (this.name.trim().length < 3) e.name = 'Escribe el nombre como aparece en la tarjeta.';
                    if (this.digits.length < 13 || !this.luhn(this.digits)) e.number = 'El número de tarjeta no es válido.';
                    const m = this.expiry.match(/^(0[1-9]|1[0-2])\/(\d{2})$/);
                    if (!m) e.expiry = 'Usa el formato MM/AA.';
                    else if (new Date(2000 + +m[2], +m[1], 0, 23, 59) < new Date()) e.expiry = 'La tarjeta está vencida.';
                    if (this.cvv.length !== this.cvvLength) e.cvv = 'El CVV debe tener ' + this.cvvLength + ' dígitos.';
                    this.errors = e;
                    return Object.keys(e).length === 0;
                },
                fill(n, e, c) { this.number = n; this.formatNumber(); this.expiry = e; this.cvv = c; if (!this.name) this.name = 'CLIENTE DEMO'; this.errors = {} },
                submitCard() {
                    if (!this.validate()) return;
                    this.step = 'otp'; this.otp = ''; this.otpError = '';
                    this.$nextTick(() => this.$refs.otp && this.$refs.otp.focus());
                },
                confirmOtp() {
                    if (!/^\d{6}$/.test(this.otp)) { this.otpError = 'Escribe los 6 dígitos del código.'; return }
                    this.step = 'processing'; this.processingStep = 0;
                    const t = setInterval(() => {
                        this.processingStep++;
                        if (this.processingStep >= 3) { clearInterval(t); this.$refs.form.submit() }
                    }, 900);
                },
            };
        }
    </script>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
         x-data="paymentForm(@js(['name' => old('card_name', ''), 'expiry' => old('expiry', '')]))">

        @include('partials.checkout-steps', ['step' => 3])

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <p class="inline-flex items-center gap-2 rounded-full bg-white border border-crema-200 px-4 py-2 text-sm shadow-soft">
                <x-icon name="clock" class="h-4 w-4 text-terracota" />
                Tu sesión de pago expira en <span class="font-mono font-bold" :class="seconds < 60 ? 'text-red-600' : ''" x-text="timer"></span>
            </p>
            <p class="inline-flex items-center gap-2 text-sm text-salvia-800"><x-icon name="shield" class="h-4 w-4" /> Protegido con 3-D Secure (simulado)</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <x-icon name="alert" class="h-5 w-5 shrink-0 mt-0.5" />
                <div>@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach</div>
            </div>
        @endif

        <div class="grid lg:grid-cols-5 gap-8">
            <form x-ref="form" method="POST" action="{{ route('checkout.pay', $order) }}" @submit.prevent="submitCard()" class="lg:col-span-3 space-y-6">
                @csrf

                {{-- Tarjeta animada --}}
                <div class="[perspective:1200px] max-w-md mx-auto lg:mx-0">
                    <div class="relative aspect-[1.586/1] w-full transition-transform duration-700 [transform-style:preserve-3d]"
                         :class="flipped ? '[transform:rotateY(180deg)]' : ''">
                        <div class="absolute inset-0 rounded-3xl p-6 text-white shadow-lift bg-gradient-to-br [backface-visibility:hidden] overflow-hidden flex flex-col justify-between transition-colors duration-500"
                             :class="cardGradient">
                            <div class="absolute -right-10 -top-10 h-44 w-44 rounded-full bg-white/10"></div>
                            <div class="absolute -left-12 -bottom-20 h-52 w-52 rounded-full bg-white/5"></div>
                            <div class="relative flex items-start justify-between">
                                <div class="h-9 w-12 rounded-md bg-gradient-to-br from-yellow-200 via-yellow-400 to-yellow-600 shadow-inner"></div>
                                <span class="font-bold italic text-xl tracking-wider" x-text="brandLabel || 'Café con Epílogo'"></span>
                            </div>
                            <div class="relative font-mono text-xl sm:text-2xl tracking-[0.15em] drop-shadow" x-text="displayNumber"></div>
                            <div class="relative flex justify-between items-end">
                                <div class="min-w-0">
                                    <p class="text-[10px] uppercase opacity-60">Titular</p>
                                    <p class="text-sm font-semibold uppercase tracking-wide truncate max-w-[15rem]" x-text="name || 'NOMBRE APELLIDO'"></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] uppercase opacity-60">Vence</p>
                                    <p class="text-sm font-semibold" x-text="expiry || 'MM/AA'"></p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute inset-0 rounded-3xl text-white shadow-lift bg-gradient-to-br [backface-visibility:hidden] [transform:rotateY(180deg)] overflow-hidden"
                             :class="cardGradient">
                            <div class="mt-8 h-11 bg-black/70"></div>
                            <div class="px-6 mt-5 flex items-center gap-3">
                                <div class="flex-1 h-9 rounded bg-white/90"></div>
                                <div class="h-9 w-16 rounded bg-white text-cafe-900 font-mono font-bold flex items-center justify-center" x-text="cvv ? cvv.replace(/./g, '*') : 'CVV'"></div>
                            </div>
                            <p class="px-6 mt-5 text-[10px] opacity-70">Tarjeta simulada &middot; Solo para pruebas</p>
                        </div>
                    </div>
                </div>

                {{-- Formulario --}}
                <div class="card p-6 sm:p-8 space-y-5">
                    <h3 class="font-display text-xl font-bold flex items-center gap-2"><x-icon name="credit-card" class="h-5 w-5 text-terracota" /> Datos de la tarjeta</h3>

                    <div>
                        <label class="block text-sm font-medium text-cafe-700">Nombre del titular</label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-cafe-300"><x-icon name="user" class="h-5 w-5" /></span>
                            <input name="card_name" x-model="name" @input="delete errors.name" autocomplete="cc-name" placeholder="Como aparece en la tarjeta" class="{{ $input }} uppercase" :class="errors.name ? '!border-red-400' : ''">
                        </div>
                        <p x-show="errors.name" x-text="errors.name" class="mt-1.5 text-sm text-red-600"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-cafe-700">Número de tarjeta</label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-cafe-300"><x-icon name="credit-card" class="h-5 w-5" /></span>
                            <input name="card_number" x-model="number" @input="formatNumber()" inputmode="numeric" autocomplete="cc-number"
                                   placeholder="1234 5678 9012 3456" class="{{ $input }} font-mono !pr-28" :class="errors.number ? '!border-red-400' : ''">
                            <span x-show="brand !== 'generic'" x-cloak x-text="brandLabel"
                                  class="absolute right-3 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-[11px] font-bold italic text-white"
                                  :class="{ 'bg-[#1a1f71]': brand === 'visa', 'bg-[#2b2b2b]': brand === 'mastercard', 'bg-[#0b6e99]': brand === 'amex' }"></span>
                        </div>
                        <p x-show="errors.number" x-text="errors.number" class="mt-1.5 text-sm text-red-600"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-cafe-700">Vencimiento</label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-cafe-300"><x-icon name="calendar" class="h-5 w-5" /></span>
                                <input name="expiry" x-model="expiry" @input="formatExpiry()" placeholder="MM/AA" maxlength="5" inputmode="numeric" autocomplete="cc-exp"
                                       class="{{ $input }} font-mono" :class="errors.expiry ? '!border-red-400' : ''">
                            </div>
                            <p x-show="errors.expiry" x-text="errors.expiry" class="mt-1.5 text-sm text-red-600"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-cafe-700">CVV</label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-cafe-300"><x-icon name="lock" class="h-5 w-5" /></span>
                                <input name="cvv" type="password" x-model="cvv" @focus="flipped = true" @blur="flipped = false"
                                       @input="cvv = cvv.replace(/\D/g, '').slice(0, cvvLength); delete errors.cvv" :maxlength="cvvLength"
                                       inputmode="numeric" autocomplete="cc-csc" :placeholder="brand === 'amex' ? '1234' : '123'"
                                       class="{{ $input }} font-mono" :class="errors.cvv ? '!border-red-400' : ''">
                            </div>
                            <p x-show="errors.cvv" x-text="errors.cvv" class="mt-1.5 text-sm text-red-600"></p>
                        </div>
                    </div>

                    @if ($msiAllowed)
                        <div>
                            <label class="block text-sm font-medium text-cafe-700 mb-1.5">Forma de pago</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ([1, 3, 6] as $m)
                                    <label class="cursor-pointer rounded-2xl border-2 p-3 text-center transition"
                                           :class="msi === '{{ $m }}' ? 'border-terracota bg-terracota-100/40' : 'border-crema-200 hover:border-cafe-300'">
                                        <input type="radio" name="msi" value="{{ $m }}" x-model="msi" class="sr-only">
                                        <span class="block font-bold text-sm">{{ $m === 1 ? 'Contado' : $m.' MSI' }}</span>
                                        <span class="block text-xs text-cafe-500">${{ number_format($order->total / $m, 2) }}{{ $m > 1 ? '/mes' : '' }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="msi" value="1">
                        <p class="text-xs text-cafe-500">Meses sin intereses disponibles en compras desde $300.</p>
                    @endif

                    <button type="submit" class="btn-primary w-full !py-4 text-base">
                        <x-icon name="lock" class="h-5 w-5" /> Pagar ${{ number_format($order->total, 2) }}
                    </button>
                    <p class="text-center text-xs text-cafe-500">Al pagar se te pedirá un código de verificación de tu banco.</p>
                </div>

                {{-- Ventana 3-D Secure --}}
                <div x-show="step === 'otp'" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-cafe-900/70 backdrop-blur-sm p-4">
                    <div x-show="step === 'otp'" x-transition.scale.95 class="w-full max-w-sm overflow-hidden rounded-3xl bg-white shadow-lift">
                        <div class="flex items-center justify-between bg-gradient-to-r from-[#1a1f71] to-[#2b3a9f] px-6 py-4 text-white">
                            <span class="font-bold tracking-wide">Banco Simulado</span>
                            <span class="flex items-center gap-1 text-xs"><x-icon name="shield" class="h-4 w-4" /> 3-D Secure</span>
                        </div>
                        <div class="p-6 text-center">
                            <p class="font-display text-2xl font-bold">Verifica que eres tú</p>
                            <p class="mt-2 text-sm text-cafe-500">
                                Enviamos un código de 6 dígitos al celular registrado de la tarjeta con terminación
                                <span class="font-mono font-semibold text-cafe-900" x-text="digits.slice(-4)"></span>.
                            </p>
                            <div class="mt-4 rounded-2xl bg-crema-100 px-4 py-3 text-sm">
                                <div class="flex justify-between"><span class="text-cafe-500">Comercio</span><span class="font-semibold">Café con Epílogo</span></div>
                                <div class="flex justify-between"><span class="text-cafe-500">Monto</span><span class="font-semibold">${{ number_format($order->total, 2) }} MXN</span></div>
                            </div>
                            <input x-ref="otp" name="otp" x-model="otp" @input="otp = otp.replace(/\D/g, '').slice(0, 6); otpError = ''"
                                   @keydown.enter.prevent="confirmOtp()" inputmode="numeric" maxlength="6" placeholder="------" autocomplete="one-time-code"
                                   class="mt-5 w-full rounded-2xl border-crema-200 py-3 text-center font-mono text-3xl tracking-[0.5em] focus:border-terracota focus:ring-terracota">
                            <p x-show="otpError" x-text="otpError" class="mt-2 text-sm text-red-600"></p>
                            <p class="mt-3 text-xs font-semibold text-oro-600">Simulación: el código es 123456</p>
                            <div class="mt-6 grid grid-cols-2 gap-3">
                                <button type="button" @click="step = 'form'" class="btn-secondary !py-2.5">Cancelar</button>
                                <button type="button" @click="confirmOtp()" class="btn-primary !py-2.5">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Procesando --}}
                <div x-show="step === 'processing'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-cafe-900/80 backdrop-blur p-4">
                    <div class="w-full max-w-sm rounded-3xl bg-white p-8 text-center shadow-lift">
                        <div class="mx-auto h-16 w-16 animate-spin rounded-full border-4 border-crema-200 border-t-terracota"></div>
                        <p class="mt-6 font-display text-2xl font-bold">Procesando tu pago</p>
                        <p class="text-sm text-cafe-500">No cierres ni recargues esta página.</p>
                        <ul class="mt-6 space-y-3 text-left text-sm">
                            <template x-for="(label, idx) in ['Conectando con el banco', 'Verificando la tarjeta', 'Autorizando el pago']" :key="idx">
                                <li class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold transition"
                                          :class="processingStep > idx ? 'bg-salvia-500 text-white' : (processingStep === idx ? 'bg-terracota-100 text-terracota-600 animate-pulse' : 'bg-crema-200 text-cafe-300')"
                                          x-text="processingStep > idx ? '✓' : idx + 1"></span>
                                    <span :class="processingStep >= idx ? 'font-medium text-cafe-900' : 'text-cafe-300'" x-text="label"></span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </form>

            {{-- Resumen --}}
            <aside class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h3 class="font-display text-xl font-bold">Resumen del pedido</h3>
                    <ul class="mt-4 divide-y divide-crema-200 text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="font-medium">{{ $item->quantity }} &times; {{ $item->product_name }}</p>
                                    @if ($item->options_text)
                                        <p class="text-xs text-cafe-500">{{ $item->options_text }}</p>
                                    @endif
                                </div>
                                <span class="font-semibold whitespace-nowrap">${{ number_format($item->subtotal, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-2 pt-4 border-t border-crema-200 space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-cafe-500">Entrega</span><span class="font-semibold text-salvia-800">Recoger en tienda</span></div>
                        <div class="flex items-baseline justify-between pt-2">
                            <span class="font-semibold">Total</span>
                            <span class="text-3xl font-bold">${{ number_format($order->total, 2) }}</span>
                        </div>
                        <p x-show="msi !== '1'" x-cloak class="text-right text-xs text-terracota-600 font-semibold">
                            <span x-text="msi"></span> pagos de ${{ number_format($order->total, 2) }} / <span x-text="msi"></span>
                        </p>
                    </div>
                </div>

                <div class="card p-6 space-y-3 text-sm">
                    @foreach ([['shield', 'Verificación 3-D Secure'], ['lock', 'Datos cifrados (simulado)'], ['check', 'No guardamos los datos de tu tarjeta']] as [$icon, $label])
                        <p class="flex items-center gap-3"><span class="h-8 w-8 rounded-xl bg-salvia-100 text-salvia-800 flex items-center justify-center"><x-icon :name="$icon" class="h-4 w-4" /></span> {{ $label }}</p>
                    @endforeach
                </div>

                <div class="rounded-3xl border border-dashed border-oro/60 bg-oro-100/50 p-5">
                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-oro-600"><x-icon name="sparkles" class="h-4 w-4" /> Tarjetas de prueba (clic para usar)</p>
                    <div class="mt-3 space-y-2">
                        @foreach ([
                            ['4242424242424242', '12/28', '123', 'Visa', 'Aprobada', 'text-salvia-800'],
                            ['5555555555554444', '12/28', '123', 'Mastercard', 'Aprobada', 'text-salvia-800'],
                            ['378282246310005', '12/28', '1234', 'Amex', 'Aprobada', 'text-salvia-800'],
                            ['4000000000000002', '12/28', '123', 'Visa', 'Rechazada', 'text-red-600'],
                            ['4000000000009995', '12/28', '123', 'Visa', 'Sin fondos', 'text-red-600'],
                        ] as [$num, $exp, $cvv, $brandName, $result, $color])
                            <button type="button" @click="fill('{{ $num }}', '{{ $exp }}', '{{ $cvv }}')"
                                    class="w-full flex items-center justify-between gap-3 rounded-xl bg-white px-3 py-2 text-left text-sm shadow-soft hover:ring-2 hover:ring-oro transition">
                                <span class="font-mono text-xs">{{ trim(chunk_split($num, 4, ' ')) }}</span>
                                <span class="text-xs"><span class="text-cafe-500">{{ $brandName }}</span> &middot; <span class="font-semibold {{ $color }}">{{ $result }}</span></span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-cafe-700">Código de verificación: <span class="font-mono font-bold">123456</span></p>
                </div>

                <form method="POST" action="{{ route('checkout.in-store', $order) }}" class="text-center">
                    @csrf
                    <button class="inline-flex items-center gap-2 text-sm text-cafe-500 hover:text-terracota-600 hover:underline">
                        <x-icon name="store" class="h-4 w-4" /> Prefiero pagar en tienda
                    </button>
                </form>
            </aside>
        </div>
    </div>
</x-app-layout>