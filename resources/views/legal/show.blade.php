<x-app-layout>
    <section class="relative overflow-hidden bg-gradient-to-br from-cafe-700 to-cafe-900 text-crema">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-oro/15 blur-3xl"></div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <p class="text-xs uppercase tracking-[0.35em] text-crema/70">Aspectos legales</p>
            <h1 class="mt-3 font-display text-4xl sm:text-5xl font-bold text-oro">{{ $pages[$page][0] }}</h1>
            <p class="mt-3 text-sm text-crema/70">Última actualización: {{ $legal['ultima_actualizacion'] }}</p>
            <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-oro/20 px-4 py-1.5 text-xs font-semibold text-oro">
                <x-icon name="book-open" class="h-4 w-4" />
                Proyecto escolar con fines académicos: los datos de la empresa son ficticios y no se realizan ventas reales.
            </p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 lg:grid-cols-[17rem_1fr]">
        <aside class="space-y-6 lg:sticky lg:top-24 h-fit">
            <nav class="card p-3">
                @foreach ($pages as $slug => [$title, $icon])
                    <a href="{{ route('legal', $slug) }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition
                              {{ $slug === $page ? 'bg-cafe-900 text-crema' : 'text-cafe-700 hover:bg-crema-100' }}">
                        <x-icon :name="$icon" class="h-4 w-4" /> {{ $title }}
                    </a>
                @endforeach
            </nav>
            <div class="card p-5 text-sm">
                <p class="font-semibold">¿Dudas sobre estos documentos?</p>
                <p class="mt-1 text-cafe-500">Escríbenos y te respondemos.</p>
                <a href="mailto:{{ $legal['correo'] }}" class="mt-3 inline-flex items-center gap-2 font-semibold text-terracota-600 hover:underline">
                    <x-icon name="mail" class="h-4 w-4" /> {{ $legal['correo'] }}
                </a>
            </div>
        </aside>

        <article class="card p-8 sm:p-10 legal">
            @include('legal.pages.' . $page)
        </article>
    </div>
</x-app-layout>