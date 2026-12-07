<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookExchange;
use App\Models\Coffee;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $paid = fn () => Order::whereIn('status', ['pagado', 'entregado']);

        $salesChart = collect(range(6, 0))->map(function ($daysAgo) use ($paid) {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->locale('es')->isoFormat('ddd D'),
                'total' => (float) $paid()->whereDate('paid_at', $date->toDateString())->sum('total'),
            ];
        });

        $lowStock = Book::where('stock', '<=', 2)->orderBy('stock')->take(4)->get()
            ->map(fn ($b) => (object) ['name' => $b->title, 'stock' => (int) $b->stock, 'url' => route('admin.books.edit', $b), 'icon' => \App\Support\Icon::svg('book-open')])
            ->concat(Coffee::where('stock', '<=', 5)->orderBy('stock')->take(3)->get()
                ->map(fn ($c) => (object) ['name' => $c->name, 'stock' => (int) $c->stock, 'url' => route('admin.coffees.edit', $c), 'icon' => \App\Support\Icon::svg('coffee')]));

        return view('admin.dashboard', [
            'salesToday'      => (float) $paid()->where('paid_at', '>=', now()->startOfDay())->sum('total'),
            'salesMonth'      => (float) $paid()->where('paid_at', '>=', now()->startOfMonth())->sum('total'),
            'ordersToday'     => Order::where('created_at', '>=', now()->startOfDay())->count(),
            'pendingOrders'   => Order::whereIn('status', ['pendiente', 'pagar_en_tienda'])->count(),
            'toDeliver'       => Order::where('status', 'pagado')->count(),
            'activeExchanges' => BookExchange::whereIn('status', ['solicitado', 'libro_recibido'])->count(),
            'clientsCount'    => User::where('role', 'cliente')->count(),
            'booksCount'      => Book::count(),
            'coffeesCount'    => Coffee::count(),
            'salesChart'      => $salesChart,
            'lowStock'        => $lowStock,
            'latestOrders'    => Order::with('user')->latest()->take(6)->get(),
        ]);
    }
}