<h2>Marca</h2>
<p>
    El nombre <strong>{{ $legal['nombre_comercial'] }}</strong> y su logotipo son el signo distintivo de la tienda.
    Titular: <strong>{{ $legal['titular_marca'] }}</strong>. Registro ante el IMPI: {{ $legal['registro_marca'] }}.
    En un negocio real se registrarían conforme a la Ley Federal de Protección a la Propiedad Industrial.
</p>

<h2>Contenido propio</h2>
<p>
    Los textos, descripciones de productos, el diseño visual, la organización del sitio y el código fuente son obra original
    del proyecto y están protegidos por la Ley Federal del Derecho de Autor.
</p>

<h2>Contenido de terceros con licencia</h2>
<div class="my-6 overflow-x-auto rounded-2xl border border-crema-200">
    <table class="min-w-full text-sm">
        <thead class="bg-crema-100 text-left">
            <tr>
                <th class="px-4 py-3">Contenido</th>
                <th class="px-4 py-3">Origen</th>
                <th class="px-4 py-3">Licencia o forma de uso</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-crema-200 text-cafe-700">
            <tr>
                <td class="px-4 py-3 font-medium">Portadas de libros</td>
                <td class="px-4 py-3"><a href="https://openlibrary.org" target="_blank" rel="noopener">Open Library</a></td>
                <td class="px-4 py-3">Los derechos son de las editoriales y autores; se usan solo para identificar los libros a la venta.</td>
            </tr>
            <tr>
                <td class="px-4 py-3 font-medium">Fotos de bebidas, promociones y eventos</td>
                <td class="px-4 py-3"><a href="https://commons.wikimedia.org" target="_blank" rel="noopener">Wikimedia Commons</a></td>
                <td class="px-4 py-3">Licencias libres (Creative Commons y similares); la autoría es de cada fotógrafo.</td>
            </tr>
            <tr>
                <td class="px-4 py-3 font-medium">Iconos</td>
                <td class="px-4 py-3">Basados en Lucide</td>
                <td class="px-4 py-3">Licencia ISC</td>
            </tr>
            <tr>
                <td class="px-4 py-3 font-medium">Tipografías Figtree y Playfair Display</td>
                <td class="px-4 py-3">Bunny Fonts</td>
                <td class="px-4 py-3">SIL Open Font License</td>
            </tr>
            <tr>
                <td class="px-4 py-3 font-medium">Software: Laravel, Tailwind CSS, Alpine.js</td>
                <td class="px-4 py-3">Código abierto</td>
                <td class="px-4 py-3">Licencia MIT</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>Reglas de uso</h2>
<ul>
    <li>Puedes consultar el sitio para uso personal y no comercial; no está permitido copiar ni reproducir su contenido sin autorización.</li>
    <li>Los datos que envían los clientes (por ejemplo, los libros que ofrecen para intercambio) solo se usan para dar el servicio.</li>
    <li>Si consideras que un contenido infringe tus derechos, repórtalo a <a href="mailto:{{ $legal['correo'] }}">{{ $legal['correo'] }}</a> y lo retiraremos tras revisarlo.</li>
</ul>