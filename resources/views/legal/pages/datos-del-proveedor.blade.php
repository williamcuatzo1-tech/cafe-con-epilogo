<h2>Información del proveedor</h2>
<p>
    Conforme a la Ley Federal de Protección al Consumidor, en una venta por internet el cliente debe poder saber quién le vende
    y cómo reclamar. Como es un proyecto escolar, estos datos son de ejemplo.
</p>

<div class="my-6 overflow-hidden rounded-2xl border border-crema-200">
    <table class="min-w-full text-sm">
        <tbody class="divide-y divide-crema-200">
            @foreach ([
                ['store', 'Nombre comercial', $legal['nombre_comercial']],
                ['user', 'Razón social', $legal['razon_social']],
                ['tag', 'RFC', $legal['rfc']],
                ['map-pin', 'Domicilio', $legal['domicilio']],
                ['phone', 'Teléfono', $legal['telefono']],
                ['mail', 'Correo electrónico', $legal['correo']],
                ['clock', 'Horario de atención', $legal['horario']],
            ] as [$icon, $label, $value])
                <tr>
                    <td class="w-1/3 bg-crema-100 px-4 py-3 font-semibold text-cafe-700">
                        <span class="inline-flex items-center gap-2"><x-icon :name="$icon" class="h-4 w-4 text-terracota" /> {{ $label }}</span>
                    </td>
                    <td class="px-4 py-3 text-cafe-900">{{ $value }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<h2>Atención a clientes y quejas</h2>
<ul>
    <li>Correo: <a href="mailto:{{ $legal['correo'] }}">{{ $legal['correo'] }}</a></li>
    <li>Teléfono: {{ $legal['telefono'] }}</li>
    <li>En tienda, durante el horario de atención.</li>
</ul>
<p>Incluye tu número de pedido (CE-...) o de intercambio (IX-...) para atenderte más rápido. Si no quedas satisfecho, puedes acudir a la <a href="https://www.gob.mx/profeco" target="_blank" rel="noopener">PROFECO</a>.</p>