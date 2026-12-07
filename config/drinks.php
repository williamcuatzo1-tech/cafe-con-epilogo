<?php

// Opciones para personalizar las bebidas. Cambia aquí nombres y precios extra.
return [
    'sizes' => [
        'chico'   => ['label' => 'Chico',   'detail' => '8 oz',  'price' => 0],
        'mediano' => ['label' => 'Mediano', 'detail' => '12 oz', 'price' => 10],
        'grande'  => ['label' => 'Grande',  'detail' => '16 oz', 'price' => 18],
    ],
    'temperatures' => [
        'caliente' => ['label' => 'Caliente', 'price' => 0],
        'helado'   => ['label' => 'Helado',   'price' => 5],
    ],
    'milks' => [
        'entera'       => ['label' => 'Entera',       'price' => 0],
        'deslactosada' => ['label' => 'Deslactosada', 'price' => 0],
        'almendra'     => ['label' => 'Almendra',     'price' => 12],
        'avena'        => ['label' => 'Avena',        'price' => 12],
        'sin_leche'    => ['label' => 'Sin leche',    'price' => 0],
    ],
    'sugar' => [
        'sin'    => 'Sin azúcar',
        'poca'   => 'Poca azúcar',
        'normal' => 'Azúcar normal',
        'extra'  => 'Extra dulce',
    ],
    'extras' => [
        'shot'     => ['label' => 'Shot extra de espresso', 'price' => 12],
        'crema'    => ['label' => 'Crema batida',           'price' => 8],
        'vainilla' => ['label' => 'Jarabe de vainilla',     'price' => 8],
        'caramelo' => ['label' => 'Jarabe de caramelo',     'price' => 8],
        'canela'   => ['label' => 'Canela',                 'price' => 0],
    ],
];