<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public const PAGES = [
        'marco-legal'            => ['Marco legal', 'book-open'],
        'aviso-de-privacidad'    => ['Aviso de privacidad', 'lock'],
        'terminos-y-condiciones' => ['Términos y condiciones', 'check'],
        'datos-del-proveedor'    => ['Datos del proveedor', 'store'],
        'propiedad-intelectual'  => ['Propiedad intelectual', 'shield'],
    ];

    public function show(string $page = 'marco-legal')
    {
        abort_unless(array_key_exists($page, self::PAGES), 404);

        return view('legal.show', [
            'page'  => $page,
            'pages' => self::PAGES,
            'legal' => config('legal'),
        ]);
    }
}