<x-guest-layout>
    <div>
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-salvia-100 text-salvia-800">
            <x-icon name="user-plus" class="h-6 w-6" />
        </span>
        <h1 class="mt-5 font-display text-3xl font-bold">Crea tu cuenta</h1>
        <p class="mt-1 text-sm text-cafe-500">Pide en línea, sigue tus pedidos e intercambia libros.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <x-auth-input name="name" label="Nombre completo" icon="user"
                      placeholder="Ej. Ana López" required autofocus autocomplete="name" />

        <x-auth-input name="email" type="email" label="Correo electrónico" icon="mail"
                      placeholder="tu@correo.com" required autocomplete="username" />

        <x-auth-input name="phone" type="tel" label="Teléfono (opcional)" icon="phone"
                      placeholder="10 dígitos" autocomplete="tel" />

        <div class="grid sm:grid-cols-2 gap-4">
            <x-auth-input name="password" type="password" label="Contraseña" icon="lock"
                          placeholder="Mínimo 8" required autocomplete="new-password" />
            <x-auth-input name="password_confirmation" type="password" label="Confirmar" icon="lock"
                          placeholder="Repítela" required autocomplete="new-password" />
        </div>

        <label class="flex items-start gap-3 text-sm text-cafe-700 cursor-pointer">
            <input type="checkbox" name="terms" value="1" required @checked(old('terms')) class="mt-0.5 rounded">
            <span>He leído y acepto el <a href="{{ route('legal', 'aviso-de-privacidad') }}" target="_blank" class="font-semibold text-terracota-600 hover:underline">Aviso de privacidad</a> y los <a href="{{ route('legal', 'terminos-y-condiciones') }}" target="_blank" class="font-semibold text-terracota-600 hover:underline">Términos y condiciones</a>.</span>
        </label>
        @error('terms')<p class="-mt-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <p class="flex items-center gap-2 text-xs text-cafe-500">
            <x-icon name="shield" class="h-4 w-4 text-salvia-500" /> Tu contraseña se guarda cifrada.
        </p>

        <button class="btn-primary w-full !py-3.5 text-base">
            Crear cuenta <x-icon name="arrow-right" class="h-5 w-5" />
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-cafe-500">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="font-semibold text-terracota-600 hover:underline">Inicia sesión</a>
    </p>
</x-guest-layout>