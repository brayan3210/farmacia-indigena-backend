<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items.product', 'payment'])
            ->paginate(10);

        return response()->json($orders);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        return response()->json($order->load('items.product', 'payment'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'shipping_address'   => 'required|string|max:500',
            'shipping_community' => 'nullable|string|max:150',
            'notes'              => 'nullable|string|max:500',
        ]);

        $cart = $request->user()->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'El carrito está vacío.'], 422);
        }

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return response()->json([
                    'message' => "Stock insuficiente para: {$item->product->name}.",
                ], 422);
            }
        }

        return DB::transaction(function () use ($request, $cart, $data) {
            $subtotal = $cart->items->sum(fn($i) => $i->product->price * $i->quantity);

            $order = Order::create([
                'user_id'            => $request->user()->id,
                'order_number'       => 'ORD-' . strtoupper(Str::random(8)),
                'status'             => 'pending',
                'subtotal'           => $subtotal,
                'total'              => $subtotal,
                'shipping_address'   => $data['shipping_address'],
                'shipping_community' => $data['shipping_community'] ?? null,
                'notes'              => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product->name,
                    'unit_price'   => $item->product->price,
                    'quantity'     => $item->quantity,
                    'subtotal'     => $item->product->price * $item->quantity,
                ]);

                $stockBefore = $item->product->stock;
                $stockAfter  = $stockBefore - $item->quantity;

                $item->product->decrement('stock', $item->quantity);

                if ($stockAfter === 0) {
                    $item->product->update(['status' => 'out_of_stock']);
                }

                InventoryMovement::create([
                    'product_id'   => $item->product_id,
                    'user_id'      => $request->user()->id,
                    'order_id'     => $order->id,
                    'type'         => 'exit',
                    'quantity'     => -$item->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockAfter,
                    'reason'       => "Venta - Orden {$order->order_number}",
                ]);
            }

            $cart->items()->delete();

            return response()->json($order->load('items.product'), 201);
        });
    }

    public function pay(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        if ($order->payment) {
            return response()->json(['message' => 'Esta orden ya tiene un pago registrado.'], 422);
        }

        $data = $request->validate([
            'method'         => 'required|in:card,transfer,cash_on_delivery',
            'card_number'    => 'required_if:method,card|nullable|string',
            'card_holder'    => 'required_if:method,card|nullable|string',
            'card_expiry'    => 'required_if:method,card|nullable|string',
            'card_cvv'       => 'required_if:method,card|nullable|string',
        ]);

        $payment = Payment::create([
            'order_id'  => $order->id,
            'reference' => 'PAY-' . strtoupper(Str::random(12)),
            'method'    => $data['method'],
            'status'    => 'approved',
            'amount'    => $order->total,
            'meta'      => ['method_detail' => $data['method']],
            'paid_at'   => now(),
        ]);

        $order->update(['status' => 'confirmed']);

        return response()->json([
            'payment' => $payment,
            'order'   => $order->fresh(['items.product', 'payment']),
            'message' => 'Pago procesado exitosamente.',
        ]);
    }
}
