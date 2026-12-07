<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookExchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExchangeController extends Controller
{
    public function index()
    {
        $exchanges = auth()->user()->exchanges()->with('requestedBook')->latest()->paginate(10);

        return view('exchanges.index', compact('exchanges'));
    }

    public function create(Request $request)
    {
        $books = Book::where('is_active', true)
            ->where('available_for_exchange', true)
            ->where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        $selected = (int) $request->query('libro', old('requested_book_id', 0));

        return view('exchanges.create', compact('books', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'offered_title'     => 'required|string|max:255',
            'offered_author'    => 'required|string|max:255',
            'offered_condition' => 'required|in:nuevo,bueno,regular',
            'requested_book_id' => 'required|integer|exists:books,id',
        ], [
            'offered_title.required'     => 'Escribe el título de tu libro.',
            'offered_author.required'    => 'Escribe el autor de tu libro.',
            'offered_condition.required' => 'Indica en qué estado está tu libro.',
            'requested_book_id.required' => 'Elige el libro que quieres llevarte.',
        ]);

        try {
            $exchange = DB::transaction(function () use ($data) {
                $book = Book::lockForUpdate()->find($data['requested_book_id']);

                if (! $book->is_active || ! $book->available_for_exchange || (int) $book->stock < 1) {
                    throw new \RuntimeException('Ese libro ya no está disponible para intercambio.');
                }

                \App\Support\StockLog::context('intercambio_apartado', null, 'Apartado para ' . auth()->user()->name); $book->decrement('stock');

                return BookExchange::create($data + [
                    'user_id' => auth()->id(),
                    'status'  => 'solicitado',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('exchanges.show', $exchange)
            ->with('success', '¡Solicitud registrada! Lleva tu libro a la tienda con este número.');
    }

    public function show(BookExchange $exchange)
    {
        $this->authorizeExchange($exchange);
        $exchange->load('requestedBook');

        return view('exchanges.show', compact('exchange'));
    }

    public function cancel(BookExchange $exchange)
    {
        $this->authorizeExchange($exchange);

        if ($exchange->status !== 'solicitado') {
            return back()->with('error', 'Este intercambio ya no se puede cancelar desde aquí. Acude a la tienda.');
        }

        DB::transaction(function () use ($exchange) {
            \App\Support\StockLog::context('intercambio_cancelado', $exchange->exchange_number); $exchange->requestedBook?->increment('stock');
            $exchange->update(['status' => 'cancelado']);
        });

        return back()->with('success', 'Intercambio cancelado.');
    }

    private function authorizeExchange(BookExchange $exchange): void
    {
        abort_unless((int) $exchange->user_id === (int) auth()->id(), 403);
    }
}