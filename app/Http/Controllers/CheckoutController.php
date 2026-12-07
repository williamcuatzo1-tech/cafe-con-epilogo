<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CardValidator;
use App\Services\Cart;
use App\Support\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public const OTP = '123456'; // codigo 3-D Secure simulado

    public function index()
    {
        $items = Cart::detailed();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('checkout.index', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:tarjeta,tienda',
            'notes'          => 'nullable|string|max:500',
        ]);

        $items = Cart::detailed();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        try {
            $order = DB::transaction(function () use ($items, $request) {
                // Revisar stock sumando las bebidas del mismo cafe con distintas opciones
                foreach ($items->groupBy(fn ($i) => $i->type . '-' . $i->product->id) as $group) {
                    $first = $group->first();
                    $fresh = $first->product->newQuery()->lockForUpdate()->find($first->product->id);
                    if ((int) $fresh->stock < $group->sum('quantity')) {
                        throw new \RuntimeException("No hay suficiente stock de {$first->name}.");
                    }
                }

                $order = Order::create([
                    'user_id'        => auth()->id(),
                    'total'          => $items->sum('subtotal'),
                    'status'         => $request->payment_method === 'tienda' ? 'pagar_en_tienda' : 'pendiente',
                    'payment_method' => $request->payment_method,
                    'notes'          => $request->notes,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_type' => get_class($item->product),
                        'product_id'   => $item->product->id,
                        'product_name' => $item->name,
                        'unit_price'   => $item->price,
                        'quantity'     => $item->quantity,
                        'subtotal'     => $item->subtotal,
                        'options'      => $item->option_labels ?: null,
                    ]);
                    StockLog::context('venta', $order->order_number);
                    $item->product->decrement('stock', $item->quantity);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        Cart::clear();

        if ($order->payment_method === 'tarjeta') {
            return redirect()->route('checkout.payment', $order);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', '¡Pedido registrado! Presenta tu número de pedido en tienda para pagar.');
    }

    public function payment(Order $order)
    {
        $this->authorizeOrder($order);
        if ($order->status !== 'pendiente') {
            return redirect()->route('orders.show', $order);
        }
        $order->load('items');

        return view('checkout.payment', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $this->authorizeOrder($order);
        if ($order->status !== 'pendiente') {
            return redirect()->route('orders.show', $order);
        }

        $request->merge(['card_number' => preg_replace('/\D/', '', (string) $request->card_number)]);

        $request->validate([
            'card_name'   => 'required|string|max:100',
            'card_number' => 'required|digits_between:13,19',
            'expiry'      => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'cvv'         => 'required|digits_between:3,4',
            'otp'         => 'required|digits:6',
            'msi'         => 'nullable|in:1,3,6',
        ], [
            'card_name.required'         => 'Escribe el nombre del titular.',
            'card_number.required'       => 'Escribe el número de la tarjeta.',
            'card_number.digits_between' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.',
            'expiry.regex'               => 'La fecha debe tener el formato MM/AA.',
            'cvv.digits_between'         => 'El CVV debe tener 3 o 4 dígitos.',
            'otp.required'               => 'Falta el código de verificación.',
            'otp.digits'                 => 'El código de verificación debe tener 6 dígitos.',
        ]);

        $keep = $request->except('card_number', 'cvv', 'otp');
        $number = $request->card_number;

        if (! CardValidator::luhn($number)) {
            return back()->withErrors(['card_number' => 'El número de tarjeta no es válido.'])->withInput($keep);
        }

        [$m, $y] = explode('/', $request->expiry);
        if (Carbon::create(2000 + (int) $y, (int) $m, 1)->endOfMonth()->isPast()) {
            return back()->withErrors(['expiry' => 'La tarjeta está vencida.'])->withInput($keep);
        }

        if ($request->otp !== self::OTP) {
            return back()->withErrors(['otp' => 'El código de verificación 3-D Secure es incorrecto (en la simulación es 123456).'])->withInput($keep);
        }

        if (str_ends_with($number, '0002')) {
            return back()->with('error', 'Pago rechazado por el banco emisor (simulación). Intenta con otra tarjeta.')->withInput($keep);
        }
        if (str_ends_with($number, '9995')) {
            return back()->with('error', 'Fondos insuficientes (simulación). Intenta con otra tarjeta o paga en tienda.')->withInput($keep);
        }

        $brand = match (true) {
            preg_match('/^3[47]/', $number) === 1          => 'American Express',
            str_starts_with($number, '4')                  => 'Visa',
            preg_match('/^(5[1-5]|2[2-7])/', $number) === 1 => 'Mastercard',
            default                                         => 'Tarjeta',
        };
        $msi = (float) $order->total >= 300 ? (int) ($request->msi ?? 1) : 1;

        $order->update([
            'status'         => 'pagado',
            'paid_at'        => now(),
            'card_last4'     => substr($number, -4),
            'transaction_id' => 'TX-' . strtoupper(Str::random(12)),
        ]);

        return redirect()->route('checkout.success', $order)->with(['paid_brand' => $brand, 'paid_msi' => $msi]);
    }

    public function success(Order $order)
    {
        $this->authorizeOrder($order);
        if (! $order->paid_at) {
            return redirect()->route('orders.show', $order);
        }
        $order->load('items');

        return view('checkout.success', [
            'order' => $order,
            'brand' => session('paid_brand', 'Tarjeta'),
            'msi'   => (int) session('paid_msi', 1),
        ]);
    }

    public function payInStore(Order $order)
    {
        $this->authorizeOrder($order);
        if ($order->status === 'pendiente') {
            $order->update(['status' => 'pagar_en_tienda', 'payment_method' => 'tienda']);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Listo, pagarás en tienda. Presenta tu número de pedido.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);
    }
}