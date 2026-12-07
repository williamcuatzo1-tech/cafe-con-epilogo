<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Coffee;
use App\Models\StockMovement;
use App\Support\StockLog;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->query('tipo');
        $reason = $request->query('motivo');
        $q = trim((string) $request->query('q', ''));
        $producto = $request->query('producto');
        $desde = $request->query('desde');
        $hasta = $request->query('hasta');

        $base = StockMovement::query()
            ->when($tipo, fn ($x) => $x->where('product_type', $tipo === 'libro' ? Book::class : Coffee::class))
            ->when($reason, fn ($x) => $x->where('reason', $reason))
            ->when($q, fn ($x) => $x->where(fn ($w) => $w
                ->where('product_name', 'like', "%$q%")
                ->orWhere('reference', 'like', "%$q%")
                ->orWhere('note', 'like', "%$q%")))
            ->when($producto, function ($x) use ($producto) {
                [$t, $id] = array_pad(explode('-', $producto, 2), 2, 0);
                $x->where('product_type', $t === 'book' ? Book::class : Coffee::class)->where('product_id', (int) $id);
            })
            ->when($desde, fn ($x) => $x->whereDate('created_at', '>=', $desde))
            ->when($hasta, fn ($x) => $x->whereDate('created_at', '<=', $hasta));

        $entradas = (int) (clone $base)->where('change', '>', 0)->sum('change');
        $salidas = (int) (clone $base)->where('change', '<', 0)->sum('change');
        $movements = (clone $base)->with('user')->latest()->paginate(25)->withQueryString();

        $products = Book::orderBy('title')->get()
            ->map(fn ($b) => ['key' => 'book-' . $b->id, 'label' => 'Libro · ' . $b->title, 'stock' => (int) $b->stock])
            ->concat(Coffee::orderBy('name')->get()
                ->map(fn ($c) => ['key' => 'coffee-' . $c->id, 'label' => 'Café · ' . $c->name, 'stock' => (int) $c->stock]));

        $current = $producto ? $products->firstWhere('key', $producto) : null;

        return view('admin.inventory.index', compact(
            'movements', 'products', 'current', 'entradas', 'salidas',
            'tipo', 'reason', 'q', 'producto', 'desde', 'hasta'
        ));
    }

    public function adjust(Request $request)
    {
        $data = $request->validate([
            'producto' => 'required|string',
            'cantidad' => 'required|integer|not_in:0',
            'nota'     => 'required|string|max:255',
        ], [
            'producto.required' => 'Elige un producto.',
            'cantidad.not_in'   => 'La cantidad no puede ser cero.',
            'nota.required'     => 'Escribe el motivo del ajuste.',
        ]);

        [$t, $id] = array_pad(explode('-', $data['producto'], 2), 2, 0);
        $product = match ($t) {
            'book'   => Book::find((int) $id),
            'coffee' => Coffee::find((int) $id),
            default  => null,
        };

        if (! $product) {
            return back()->withInput()->with('error', 'Producto no encontrado.');
        }

        $qty = (int) $data['cantidad'];
        if ((int) $product->stock + $qty < 0) {
            return back()->withInput()->with('error', 'El ajuste dejaría el stock en negativo. Stock actual: ' . $product->stock . '.');
        }

        StockLog::context('ajuste_manual', null, $data['nota']);
        $qty > 0 ? $product->increment('stock', $qty) : $product->decrement('stock', abs($qty));

        return back()->with('success', 'Inventario ajustado: ' . ($qty > 0 ? '+' : '') . $qty . ' a "' . $product->display_name . '".');
    }
}