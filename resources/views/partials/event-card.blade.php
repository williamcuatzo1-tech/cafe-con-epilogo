<article class="group card overflow-hidden flex flex-col transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <div class="relative h-52 overflow-hidden">
        @if ($event->image)
            <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}"
                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
        @else
            <div class="h-full w-full bg-gradient-to-br from-salvia-500 to-salvia-800"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-cafe-900/90 via-cafe-900/20 to-transparent"></div>

        @if ($event->event_at)
            <div class="absolute top-4 left-4 rounded-2xl bg-white text-cafe-900 text-center px-3 py-2 shadow-lift min-w-[3.5rem]">
                <p class="text-2xl font-bold leading-none">{{ $event->event_at->format('d') }}</p>
                <p class="text-[11px] uppercase font-bold text-terracota-600">{{ $event->event_at->locale('es')->isoFormat('MMM') }}</p>
            </div>
        @endif
        @if ($event->highlight)
            <span class="absolute top-4 right-4 rounded-full bg-oro px-3 py-1 text-xs font-bold text-cafe-900">{{ $event->highlight }}</span>
        @endif

        <div class="absolute bottom-4 left-4 right-4">
            @if ($event->kicker)
                <p class="text-[11px] uppercase tracking-[0.3em] text-crema/80">{{ $event->kicker }}</p>
            @endif
            <h3 class="font-display text-xl font-bold text-white leading-snug">{{ $event->title }}</h3>
        </div>
    </div>
    <div class="p-5 flex-1 flex flex-col gap-2 text-sm">
        @if ($event->event_at)
            <p class="flex items-center gap-2 text-cafe-700">
                <x-icon name="clock" class="h-4 w-4 text-terracota" />
                <span class="capitalize">{{ $event->event_at->locale('es')->isoFormat('dddd D [de] MMMM, h:mm a') }}</span>
            </p>
        @endif
        @if ($event->location)
            <p class="flex items-center gap-2 text-cafe-700">
                <x-icon name="map-pin" class="h-4 w-4 text-terracota" /> {{ $event->location }}
            </p>
        @endif
        @if ($event->description)
            <p class="text-cafe-500 line-clamp-2">{{ $event->description }}</p>
        @endif
        @if ($event->button_text && $event->button_url)
            <a href="{{ $event->button_url }}" class="mt-auto pt-2 inline-flex items-center gap-1 font-semibold text-terracota-600 hover:underline">
                {{ $event->button_text }} <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        @endif
    </div>
</article>