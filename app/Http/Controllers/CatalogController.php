<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Coffee;
use App\Models\Promotion;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->query('tipo', 'todos');
        $q = trim((string) $request->query('q', ''));

        $books = collect();
        $coffees = collect();

        if ($tipo !== 'cafes') {
            $books = Book::where('is_active', true)
                ->when($q, fn ($query) => $query->where(fn ($w) => $w
                    ->where('title', 'like', "%$q%")
                    ->orWhere('author', 'like', "%$q%")
                    ->orWhere('genre', 'like', "%$q%")))
                ->orderBy('title')
                ->get();
        }

        if ($tipo !== 'libros') {
            $coffees = Coffee::where('is_active', true)
                ->when($q, fn ($query) => $query->where(fn ($w) => $w
                    ->where('name', 'like', "%$q%")
                    ->orWhere('origin', 'like', "%$q%")))
                ->orderBy('name')
                ->get();
        }

        $promotions = Promotion::visible()->where('type', 'promocion')->orderBy('sort_order')->get();
        $events = Promotion::upcomingEvents()->take(3)->get();

        return view('catalog.index', compact('books', 'coffees', 'tipo', 'q', 'promotions', 'events'));
    }
}