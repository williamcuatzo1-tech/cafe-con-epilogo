@props(['name', 'label', 'icon', 'type' => 'text', 'value' => null])
@php $isPassword = $type === 'password'; @endphp
<div x-data="{ show: false }">
    <label for="{{ $name }}" class="block text-sm font-medium text-cafe-700">{{ $label }}</label>
    <div class="relative mt-1.5">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-cafe-300">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
        <input id="{{ $name }}" name="{{ $name }}"
               @if ($isPassword) type="password" :type="show ? 'text' : 'password'" @else type="{{ $type }}" value="{{ old($name, $value) }}" @endif
               {{ $attributes->merge(['class' => 'block w-full rounded-2xl border-crema-200 bg-crema/70 py-3 pl-12 '.($isPassword ? 'pr-12' : 'pr-4').' text-cafe-900 placeholder:text-cafe-300 transition focus:bg-white focus:border-terracota focus:ring-terracota '.($errors->has($name) ? '!border-red-400 !bg-red-50/50' : '')]) }}>
        @if ($isPassword)
            <button type="button" @click="show = !show" :title="show ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-cafe-300 hover:text-cafe-700">
                <span x-show="!show"><x-icon name="eye" class="h-5 w-5" /></span>
                <span x-show="show" x-cloak><x-icon name="eye-off" class="h-5 w-5" /></span>
            </button>
        @endif
    </div>
    @error($name)
        <p class="mt-1.5 flex items-center gap-1 text-sm text-red-600"><x-icon name="alert" class="h-4 w-4" /> {{ $message }}</p>
    @enderror
</div>