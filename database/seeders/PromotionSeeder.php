<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'type' => 'promocion', 'kicker' => 'Saludable y delicioso', 'title' => 'Menú de café',
                'highlight' => 'Desde $40', 'sort_order' => 1,
                'description' => 'Granos mexicanos de Chiapas, Veracruz y Oaxaca, preparados al momento.',
                'button_text' => 'Ver cafés', 'button_url' => '/?tipo=cafes',
                'ends_at' => now()->addDays(30)->toDateString(),
            ],
            [
                'type' => 'promocion', 'kicker' => 'Oferta de fin de semana', 'title' => 'Café de olla 2x1',
                'highlight' => '2x1', 'sort_order' => 2,
                'description' => 'Sábados y domingos, dos cafés de olla al precio de uno. Válido en tienda.',
                'button_text' => 'Pedir ahora', 'button_url' => '/?tipo=cafes',
                'ends_at' => now()->addDays(21)->toDateString(),
            ],
            [
                'type' => 'promocion', 'kicker' => 'Combo lector', 'title' => 'Libro + café',
                'highlight' => '15% desc.', 'sort_order' => 3,
                'description' => 'Compra cualquier libro y tu café va con 15% de descuento al pagar en tienda.',
                'button_text' => 'Ver libros', 'button_url' => '/?tipo=libros',
                'ends_at' => now()->addDays(45)->toDateString(),
            ],
            [
                'type' => 'evento', 'kicker' => 'Club de lectura', 'title' => 'Noche de lectura: Pedro Páramo',
                'highlight' => 'Entrada libre', 'sort_order' => 1,
                'description' => 'Platicamos la novela de Juan Rulfo con café de olla y pan dulce.',
                'event_at' => now()->addDays(7)->setTime(19, 0), 'location' => 'Sala de lectura',
            ],
            [
                'type' => 'evento', 'kicker' => 'Intercambio', 'title' => 'Feria del intercambio',
                'highlight' => 'Sin costo', 'sort_order' => 2,
                'description' => 'Trae los libros que ya leíste y cámbialos por otros. Habrá café de cortesía.',
                'event_at' => now()->addDays(14)->setTime(11, 0), 'location' => 'Café con Epílogo',
                'button_text' => 'Solicitar intercambio', 'button_url' => '/intercambios/nuevo',
            ],
            [
                'type' => 'evento', 'kicker' => 'Taller', 'title' => 'Cata de café mexicano',
                'highlight' => 'Cupo limitado', 'sort_order' => 3,
                'description' => 'Aprende a distinguir los sabores del café de cada región de México.',
                'event_at' => now()->addDays(21)->setTime(17, 30), 'location' => 'Barra de café',
            ],
        ];

        foreach ($items as $item) {
            Promotion::updateOrCreate(['title' => $item['title']], $item + ['is_active' => true]);
        }
    }
}