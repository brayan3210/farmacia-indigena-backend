<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getOrCreateCart(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user()->id);
        $cart->load(['items.product.category']);

        $items = $cart->items->map(fn($item) => [
            'id'       => $item->id,
            'quantity' => $item->quantity,
            'product'  => $item->product,
            'subtotal' => $item->product->price * $item->quantity,
        ]);

        return response()->json([
            'items' => $items,
            'total' => $items->sum('subtotal'),
            'count' => $items->sum('quantity'),
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:50',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->status !== 'active') {
            return response()->json(['message' => 'Producto no disponible.'], 422);
        }

        $cart = $this->getOrCreateCart($request->user()->id);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $data['product_id'])
            ->first();

        if ($item) {
            $newQty = $item->quantity + $data['quantity'];
            if ($newQty > $product->stock) {
                return response()->json(['message' => 'Stock insuficiente.'], 422);
            }
            $item->update(['quantity' => $newQty]);
        } else {
            if ($data['quantity'] > $product->stock) {
                return response()->json(['message' => 'Stock insuficiente.'], 422);
            }
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $data['product_id'],
                'quantity'   => $data['quantity'],
            ]);
        }

        return $this->index($request);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $data = $request->validate(['quantity' => 'required|integer|min:1|max:50']);

        if ($data['quantity'] > $cartItem->product->stock) {
            return response()->json(['message' => 'Stock insuficiente.'], 422);
        }

        $cartItem->update(['quantity' => $data['quantity']]);
        return $this->index($request);
    }

    public function remove(Request $request, CartItem $cartItem): JsonResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $cartItem->delete();
        return $this->index($request);
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request->user()->id);
        $cart->items()->delete();
        return response()->json(['message' => 'Carrito vaciado.', 'items' => [], 'total' => 0, 'count' => 0]);
    }
}
