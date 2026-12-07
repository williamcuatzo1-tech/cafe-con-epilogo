<x-guest-layout>
    <div>
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-terracota-100 text-terracota-600">
            <x-icon name="log-in" class="h-6 w-6" />
        </span>
        <h1 class="mt-5 font-display text-3xl font-bold">Bienvenido de nuevo</h1>
        <p class="mt-1 text-sm text-cafe-500">Inicia sesión para pedir, pagar e intercambiar libros.</p>
    </div>

    @if (session('status'))
        <div class="mt-5 rounded-2xl bg-salvia-100 px-4 py-3 text-sm font-medium text-salvia-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <x-auth-input name="email" type="email" label="Correo electrónico" icon="mail"
                      placeholder="tu@correo.com" required autofocus autocomplete="username" />

        <x-auth-input name="password" type="password" label="Contraseña" icon="lock"
                      placeholder="Tu contraseña" required autocomplete="current-password" />

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-cafe-700 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded">
                Recordarme
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-terracota-600 hover:underline">¿Olvidaste tu contraseña?</a>
            @endif
        </div>

        <button class="btn-primary w-full !py-3.5 text-base">
            Iniciar sesión <x-icon name="arrow-right" class="h-5 w-5" />
        </button>
    </form>

    @env('local')
        <div class="mt-6 rounded-2xl border border-dashed border-oro/60 bg-oro-100/50 p-4">
            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-oro-600">
                <x-icon name="sparkles" class="h-4 w-4" /> Cuentas de prueba
            </p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                @foreach ([['Administrador', 'admin@cafeconepilogo.com', 'admin123', 'shield'], ['Cliente', 'cliente@demo.com', 'cliente123', 'user']] as [$label, $mail, $pass, $icon])
                    <button type="button"
                            onclick="document.getElementById('email').value='{{ $mail }}'; document.getElementById('password').value='{{ $pass }}';"
                            class="flex items-center gap-2 rounded-xl bg-white px-3 py-2 text-left text-sm shadow-soft hover:ring-2 hover:ring-oro transition">
                        <x-icon :name="$icon" class="h-4 w-4 text-cafe-500" />
                        <span class="font-semibold">{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endenv

    <div class="mt-8 flex items-center gap-4">
        <span class="h-px flex-1 bg-crema-200"></span>
        <span class="text-xs uppercase tracking-wider text-cafe-300">¿Eres nuevo?</span>
        <span class="h-px flex-1 bg-crema-200"></span>
    </div>

    <a href="{{ route('register') }}" class="btn-secondary mt-5 w-full !py-3">
        <x-icon name="user-plus" class="h-5 w-5" /> Crear una cuenta gratis
    </a>
</x-guest-layout>