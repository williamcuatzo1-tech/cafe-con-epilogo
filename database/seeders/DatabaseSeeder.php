<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Coffee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@cafeconepilogo.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@demo.com',
            'password' => 'cliente123',
            'role' => 'cliente',
        ]);

        $books = [
            ['title' => 'Cien años de soledad', 'author' => 'Gabriel García Márquez', 'genre' => 'Novela', 'price' => 299, 'stock' => 5, 'available_for_exchange' => true],
            ['title' => 'Pedro Páramo', 'author' => 'Juan Rulfo', 'genre' => 'Novela', 'price' => 189, 'stock' => 8, 'available_for_exchange' => true],
            ['title' => 'El principito', 'author' => 'Antoine de Saint-Exupéry', 'genre' => 'Infantil', 'price' => 149, 'stock' => 10, 'available_for_exchange' => false],
            ['title' => 'Rayuela', 'author' => 'Julio Cortázar', 'genre' => 'Novela', 'price' => 259, 'stock' => 3, 'available_for_exchange' => true],
        ];
        foreach ($books as $b) {
            Book::create($b + ['description' => 'Un clásico para acompañar con tu café favorito.']);
        }

        $coffees = [
            ['name' => 'Americano', 'origin' => 'Chiapas', 'roast_level' => 'medio', 'price' => 45, 'stock' => 100],
            ['name' => 'Capuchino', 'origin' => 'Veracruz', 'roast_level' => 'medio', 'price' => 55, 'stock' => 100],
            ['name' => 'Latte de vainilla', 'origin' => 'Oaxaca', 'roast_level' => 'claro', 'price' => 60, 'stock' => 100],
            ['name' => 'Espresso doble', 'origin' => 'Chiapas', 'roast_level' => 'oscuro', 'price' => 40, 'stock' => 100],
            ['name' => 'Café de olla', 'origin' => 'Puebla', 'roast_level' => 'oscuro', 'price' => 50, 'stock' => 100],
        ];
        foreach ($coffees as $c) {
            Coffee::create($c + ['description' => 'Preparado al momento con granos mexicanos.']);
        }
    }
}