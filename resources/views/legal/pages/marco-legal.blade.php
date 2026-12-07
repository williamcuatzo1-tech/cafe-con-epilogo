<h2>Aspectos legales aplicables</h2>
<p>
    {{ $legal['nombre_comercial'] }} es una tienda en línea mexicana de libros y cafés, así que le aplican cuatro áreas de la ley:
    datos personales, protección al consumidor, comercio electrónico y propiedad intelectual.
    Al ser un proyecto escolar, los datos de la empresa son ficticios y no se hacen ventas reales,
    pero el sitio se diseñó como si fuera a operar.
</p>

<div class="my-6 overflow-x-auto rounded-2xl border border-crema-200">
    <table class="min-w-full text-sm">
        <thead class="bg-crema-100 text-left">
            <tr>
                <th class="px-4 py-3">Ley o norma</th>
                <th class="px-4 py-3">Qué regula</th>
                <th class="px-4 py-3">Cómo aplica a la tienda</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-crema-200 text-cafe-700">
            @foreach ([
                ['Ley Federal de Protección de Datos Personales en Posesión de los Particulares (DOF 20/03/2025)', 'Cómo las empresas recaban, usan y protegen datos personales', 'Obliga a publicar un aviso de privacidad y a pedir el consentimiento del cliente al registrarse'],
                ['Ley Federal de Protección al Consumidor (LFPC)', 'Derechos de los consumidores, incluidas las compras por internet', 'Exige informar precios, condiciones de compra, cancelaciones y los datos de contacto del proveedor'],
                ['Código de Comercio (comercio electrónico)', 'Validez de los actos de comercio hechos por medios electrónicos', 'Da validez a los pedidos y pagos hechos en el sitio'],
                ['NMX-COE-001-SCFI-2018 (norma mexicana voluntaria)', 'Buenas prácticas de información en comercio electrónico', 'Guía de qué mostrar: proveedor, términos, privacidad y políticas'],
                ['Ley Federal del Derecho de Autor', 'Obras como textos, fotografías, diseños y software', 'Protege el contenido propio y obliga a respetar las licencias de imágenes y código de terceros'],
                ['Ley Federal de Protección a la Propiedad Industrial', 'Marcas y signos distintivos, registrados ante el IMPI', 'Protege el nombre y logotipo "Café con Epílogo" como marca'],
            ] as [$ley, $regula, $aplica])
                <tr>
                    <td class="px-4 py-3 font-semibold text-cafe-900">{{ $ley }}</td>
                    <td class="px-4 py-3">{{ $regula }}</td>
                    <td class="px-4 py-3">{{ $aplica }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<p>
    Desde la ley de 2025, la autoridad en protección de datos personales es la
    <strong>Secretaría Anticorrupción y Buen Gobierno</strong>, que sustituyó al INAI.
</p>

<h2>Documentos de esta sección</h2>
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ([
        ['aviso-de-privacidad', 'lock', 'Aviso de privacidad', 'Qué datos recabamos, para qué y cómo ejercer tus derechos ARCO.'],
        ['terminos-y-condiciones', 'check', 'Términos y condiciones', 'Reglas de compra, pago, recolección, devoluciones e intercambios.'],
        ['datos-del-proveedor', 'store', 'Datos del proveedor', 'Quién vende, dónde se ubica y cómo presentar una queja.'],
        ['propiedad-intelectual', 'shield', 'Propiedad intelectual', 'Marca, contenido propio e imágenes de terceros con licencia.'],
    ] as [$slug, $icon, $title, $text])
        <a href="{{ route('legal', $slug) }}" class="!no-underline flex items-start gap-3 rounded-2xl border border-crema-200 p-4 transition hover:border-terracota hover:bg-crema-100">
            <span class="h-10 w-10 shrink-0 rounded-xl bg-terracota-100 text-terracota-600 flex items-center justify-center"><x-icon :name="$icon" class="h-5 w-5" /></span>
            <span>
                <span class="block font-semibold text-cafe-900">{{ $title }}</span>
                <span class="block text-sm font-normal text-cafe-500">{{ $text }}</span>
            </span>
        </a>
    @endforeach
</div>