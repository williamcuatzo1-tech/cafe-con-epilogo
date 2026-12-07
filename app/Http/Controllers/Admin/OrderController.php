<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('estado');
        $q = trim((string) $request->query('q', ''));

        $orders = Order::with('user')->withCount('items')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('order_number', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u
                    ->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%"))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'q', 'counts'));
    }

    public function search(Request $request)
    {
        $number = strtoupper(trim((string) $request->query('numero', '')));

        if (str_starts_with($number, 'IX')) {
            return redirect()->route('admin.exchanges.search', ['numero' => $number]);
        }
        if ($number === '') {
            return redirect()->route('admin.orders.index');
        }

        $exact = Order::where('order_number', $number)->first();
        if ($exact) {
            return redirect()->route('admin.orders.show', $exact);
        }

        $matches = Order::where('order_number', 'like', "%$number%")->limit(2)->get();
        if ($matches->count() === 1) {
            return redirect()->route('admin.orders.show', $matches->first());
        }
        if ($matches->isEmpty()) {
            return back()->with('error', "No existe ningún pedido con el número $number.");
        }

        return redirect()->route('admin.orders.index', ['q' => $number]);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['action' => 'required|in:pagar,preparar,listo,entregar,cancelar']);

        switch ($data['action']) {
            case 'pagar':
                if (! in_array($order->status, ['pendiente', 'pagar_en_tienda'])) {
                    return back()->with('error', 'Este pedido no se puede marcar como pagado.');
                }
                $order->update(['status' => 'pagado', 'paid_at' => now(), 'payment_method' => 'tienda']);

                return back()->with('success', 'Pago en tienda registrado.');

            case 'preparar':
                if (! $order->isActive() || $order->prep_status) {
                    return back()->with('error', 'Este pedido no se puede poner en preparación.');
                }
                $order->update(['prep_status' => 'preparando', 'preparing_at' => now()]);

                return back()->with('success', 'El pedido está en preparación. El cliente ya lo ve en su cuenta.');

            case 'listo':
                if ($order->prep_status !== 'preparando') {
                    return back()->with('error', 'Primero hay que empezar a preparar el pedido.');
                }
                $order->update(['prep_status' => 'listo', 'ready_at' => now()]);

                return back()->with('success', 'Pedido listo para recoger. El cliente ya recibió el aviso en su cuenta.');

            case 'entregar':
                if ($order->status !== 'pagado') {
                    return back()->with('error', 'Solo se pueden entregar pedidos que ya están pagados.');
                }
                $order->update([
                    'status'       => 'entregado',
                    'delivered_at' => now(),
                    'prep_status'  => $order->prep_status ?? 'listo',
                ]);

                return back()->with('success', 'Pedido marcado como entregado.');

            case 'cancelar':
                if (in_array($order->status, ['entregado', 'cancelado'])) {
                    return back()->with('error', 'Este pedido ya no se puede cancelar.');
                }
                DB::transaction(function () use ($order) {
                    foreach ($order->items as $item) {
                        StockLog::context('cancelacion', $order->order_number);
                        $item->product?->increment('stock', $item->quantity);
                    }
                    $order->update(['status' => 'cancelado']);
                });

                return back()->with('success', 'Pedido cancelado y stock devuelto al inventario.');
        }

        return back();
    }
}