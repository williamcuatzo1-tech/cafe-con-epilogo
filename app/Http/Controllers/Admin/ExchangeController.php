<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookExchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExchangeController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('estado');
        $q = trim((string) $request->query('q', ''));

        $exchanges = BookExchange::with(['user', 'requestedBook'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('exchange_number', 'like', "%$q%")
                ->orWhere('offered_title', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%"))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = BookExchange::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.exchanges.index', compact('exchanges', 'status', 'q', 'counts'));
    }

    public function search(Request $request)
    {
        $number = strtoupper(trim((string) $request->query('numero', '')));
        if ($number === '') {
            return redirect()->route('admin.exchanges.index');
        }

        $exact = BookExchange::where('exchange_number', $number)->first();
        if ($exact) {
            return redirect()->route('admin.exchanges.show', $exact);
        }

        $matches = BookExchange::where('exchange_number', 'like', "%$number%")->limit(2)->get();
        if ($matches->count() === 1) {
            return redirect()->route('admin.exchanges.show', $matches->first());
        }
        if ($matches->isEmpty()) {
            return back()->with('error', "No existe ningún intercambio con el número $number.");
        }

        return redirect()->route('admin.exchanges.index', ['q' => $number]);
    }

    public function show(BookExchange $exchange)
    {
        $exchange->load(['user', 'requestedBook']);

        return view('admin.exchanges.show', compact('exchange'));
    }

    public function updateStatus(Request $request, BookExchange $exchange)
    {
        $data = $request->validate([
            'action'      => 'required|in:recibir,completar,cancelar,nota',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        switch ($data['action']) {
            case 'nota':
                $exchange->update(['admin_notes' => $data['admin_notes']]);

                return back()->with('success', 'Nota guardada.');

            case 'recibir':
                if ($exchange->status !== 'solicitado') {
                    return back()->with('error', 'Este intercambio no está esperando el libro del cliente.');
                }
                $exchange->update(['status' => 'libro_recibido', 'received_at' => now()]);

                return back()->with('success', 'Libro del cliente recibido. Ya puede recoger su libro nuevo.');

            case 'completar':
                if ($exchange->status !== 'libro_recibido') {
                    return back()->with('error', 'Primero hay que recibir el libro del cliente.');
                }

                $message = 'Intercambio completado.';

                DB::transaction(function () use ($exchange, $request, &$message) {
                    $exchange->update(['status' => 'completado', 'completed_at' => now()]);

                    if ($request->boolean('add_to_inventory')) { \App\Support\StockLog::context('intercambio_recibido', $exchange->exchange_number);
                        $existing = Book::where('title', $exchange->offered_title)
                            ->where('author', $exchange->offered_author)
                            ->first();

                        if ($existing) {
                            $existing->increment('stock');
                            $message .= ' Se sumó 1 ejemplar a "' . $existing->title . '".';
                        } else {
                            Book::create([
                                'title'                  => $exchange->offered_title,
                                'author'                 => $exchange->offered_author,
                                'description'            => 'Libro recibido por intercambio (estado: ' . $exchange->offered_condition . ').',
                                'price'                  => 0,
                                'stock'                  => 1,
                                'available_for_exchange' => true,
                                'is_active'              => false,
                            ]);
                            $message .= ' El libro recibido se agregó oculto en Libros: ponle precio y actívalo.';
                        }
                    }
                });

                return back()->with('success', $message);

            case 'cancelar':
                if (in_array($exchange->status, ['completado', 'cancelado'])) {
                    return back()->with('error', 'Este intercambio ya no se puede cancelar.');
                }
                DB::transaction(function () use ($exchange) {
                    \App\Support\StockLog::context('intercambio_cancelado', $exchange->exchange_number); $exchange->requestedBook?->increment('stock');
                    $exchange->update(['status' => 'cancelado']);
                });

                return back()->with('success', 'Intercambio cancelado y libro devuelto al inventario.');
        }

        return back();
    }
}