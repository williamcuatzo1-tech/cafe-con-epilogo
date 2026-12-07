<article class="group relative overflow-hidden rounded-3xl bg-cafe-900 text-crema shadow-lift min-h-[20rem] flex">
    @if ($promo->image)
        <img src="{{ asset('storage/'.$promo->image) }}" alt="{{ $promo->title }}"
             class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-cafe-900 via-cafe-900/85 to-cafe-900/20"></div>
    <div class="relative p-8 flex flex-col justify-center max-w-md">
        @if ($promo->kicker)
            <p class="text-xs uppercase tracking-[0.35em] text-crema/80">{{ $promo->kicker }}</p>
        @endif
        <h3 class="mt-2 font-display text-4xl font-bold uppercase leading-none text-oro">{{ $promo->title }}</h3>
        @if ($promo->highlight)
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span class="border-2 border-crema/70 px-3 py-1 text-[11px] font-bold uppercase tracking-wider">Oferta especial</span>
                <span class="font-display text-2xl font-bold text-oro">{{ $promo->highlight }}</span>
            </div>
        @endif
        @if ($promo->description)
            <p class="mt-4 text-sm text-crema/85">{{ $promo->description }}</p>
        @endif
        <div class="mt-6 flex flex-wrap items-center gap-4">
            @if ($promo->button_text && $promo->button_url)
                <a href="{{ $promo->button_url }}" class="inline-flex items-center gap-2 rounded-full bg-oro px-5 py-2.5 text-sm font-bold uppercase text-cafe-900 hover:bg-oro-600 transition">
                    {{ $promo->button_text }} <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @endif
            @if ($promo->ends_at)
                <span class="flex items-center gap-1.5 text-xs text-crema/70">
                    <x-icon name="calendar" class="h-4 w-4 text-oro" /> Hasta el {{ $promo->ends_at->locale('es')->isoFormat('D [de] MMMM') }}
                </span>
            @endif
        </div>
    </div>
</article>