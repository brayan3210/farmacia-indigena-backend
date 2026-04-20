<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = InventoryMovement::with(['product', 'user', 'order'])->latest();

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->paginate(20));
    }

    public function adjust(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|not_in:0',
            'reason'     => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $stockBefore = $product->stock;
        $newStock    = max(0, $stockBefore + $data['quantity']);

        $product->update([
            'stock'  => $newStock,
            'status' => $newStock > 0 ? 'active' : 'out_of_stock',
        ]);

        $movement = InventoryMovement::create([
            'product_id'   => $product->id,
            'user_id'      => $request->user()->id,
            'type'         => $data['quantity'] > 0 ? 'entry' : 'exit',
            'quantity'     => $data['quantity'],
            'stock_before' => $stockBefore,
            'stock_after'  => $newStock,
            'reason'       => $data['reason'],
        ]);

        return response()->json(['movement' => $movement, 'product' => $product->fresh()]);
    }

    public function lowStock(): JsonResponse
    {
        $products = Product::where('stock', '<=', 10)->where('status', '!=', 'inactive')->with('category')->get();
        return response()->json($products);
    }
}
