@php
    $input = 'mt-1 w-full rounded-xl border-crema-200 focus:border-terracota focus:ring-terracota';
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-2xl font-bold">{{ $user->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 text-red-700 px-4 py-3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
              class="bg-white rounded-2xl shadow-sm border border-crema-200 p-6 space-y-5">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div class="grid sm:grid-cols-2 gap-5">
                <label class="block">
                    <span class="text-sm font-medium">Nombre completo *</span>
                    <input name="name" value="{{ old('name', $user->name) }}" required class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Correo electrónico *</span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Teléfono</span>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="{{ $input }}">
                </label>
                <label class="block">
                    <span class="text-sm font-medium">Rol *</span>
                    <select name="role" class="{{ $input }}">
                        <option value="cliente" @selected(old('role', $user->role) === 'cliente')>Cliente</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrador</option>
                    </select>
                </label>
            </div>

            <div class="border-t border-crema-200 pt-5">
                <p class="text-sm font-semibold">
                    {{ $user->exists ? 'Cambiar contraseña (déjalo vacío para no cambiarla)' : 'Contraseña *' }}
                </p>
                <div class="grid sm:grid-cols-2 gap-5 mt-2">
                    <label class="block">
                        <span class="text-sm">Contraseña</span>
                        <input type="password" name="password" autocomplete="new-password" @if (! $user->exists) required @endif class="{{ $input }}">
                    </label>
                    <label class="block">
                        <span class="text-sm">Confirmar contraseña</span>
                        <input type="password" name="password_confirmation" autocomplete="new-password" @if (! $user->exists) required @endif class="{{ $input }}">
                    </label>
                </div>
                <p class="text-xs text-cafe-500 mt-2">Mínimo 8 caracteres.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button class="rounded-full bg-terracota hover:bg-terracota-600 text-white px-6 py-2 font-semibold">Guardar</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-full border border-crema-200 px-6 py-2 hover:bg-crema-100">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>