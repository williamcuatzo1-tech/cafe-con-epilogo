<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-2.5 bg-terracota border border-transparent rounded-full font-semibold text-sm text-white hover:bg-terracota-600 focus:outline-none focus:ring-2 focus:ring-terracota focus:ring-offset-2 disabled:opacity-50 transition']) }}>
    {{ $slot }}
</button>