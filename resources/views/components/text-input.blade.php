@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-crema-200 focus:border-terracota focus:ring-terracota rounded-xl shadow-sm']) }}>