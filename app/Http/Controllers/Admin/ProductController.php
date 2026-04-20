<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        return response()->json($query->orderBy('name')->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'                  => 'required|string|max:255',
            'category_id'           => 'required|exists:categories,id',
            'description'           => 'nullable|string',
            'price'                 => 'required|numeric|min:0',
            'stock'                 => 'required|integer|min:0',
            'unit'                  => 'nullable|string|max:50',
            'brand'                 => 'nullable|string|max:100',
            'requires_prescription' => 'boolean',
            'status'                => 'in:active,inactive,out_of_stock',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(4);

        $product = Product::create($data);
        return response()->json($product->load('category'), 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load('category', 'inventoryMovements'));
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'name'                  => 'sometimes|string|max:255',
            'category_id'           => 'sometimes|exists:categories,id',
            'description'           => 'nullable|string',
            'price'                 => 'sometimes|numeric|min:0',
            'stock'                 => 'sometimes|integer|min:0',
            'unit'                  => 'nullable|string|max:50',
            'brand'                 => 'nullable|string|max:100',
            'requires_prescription' => 'boolean',
            'status'                => 'in:active,inactive,out_of_stock',
        ]);

        $product->update($data);
        return response()->json($product->fresh('category'));
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->update(['status' => 'inactive']);
        return response()->json(['message' => 'Producto desactivado.']);
    }

    public function uploadImage(Request $request, Product $product): JsonResponse
    {
        $request->validate(['image' => 'required|image|max:4096']);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $path = $request->file('image')->store('products', 'public');
        $product->update(['image' => $path]);

        return response()->json(['image_url' => Storage::url($path)]);
    }

    public function categories(): JsonResponse
    {
        return response()->json(Category::all());
    }
}
