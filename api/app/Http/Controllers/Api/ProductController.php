<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    
    /**public function index()
    {
        $products = Product::all();
        return $products;

    }

    public function store(Request $request)
    {
        ----$product = new Product();
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        $product->save();----
        $product = Product::create([
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
    ]);

    return response()->json([
        'message' => 'Producto creado correctamente',
        'product' => $product
    ], 201);

    }

    public function show(string $id)
    {
        $product = Product::find($id);
        return $product;

    }

    public function update(Request $request, string $id)
    {
        ----$product = Product::findOrFail($request->id);
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        $product->save();
        return $product;----
        $product = Product::findOrFail($id);
    $product->description = $request->description;
    $product->price = $request->price;
    $product->stock = $request->stock;

    $product->save();
    return response()->json([
        'message' => 'Producto actualizado correctamente',
        'product' => $product
    ], 200);

    }

    public function destroy(string $id)
    {
        $product = Product::destroy($id);
        return $product;
    }*/
        // Mostrar todos los productos
    public function index()
    {
        $products = Product::all();
        return response()->json($products, 200);
    }

    // Crear un nuevo producto
    public function store(Request $request)
    {
        // Validación opcional
        $request->validate([
            'description' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $product = Product::create([
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Producto creado correctamente',
            'product' => $product
        ], 201);
    }

    // Mostrar un producto específico
    public function show(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        return response()->json($product, 200);
    }

    // Actualizar un producto
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $request->validate([
            'description' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $product->update([
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'product' => $product
        ], 200);
    }

    // Eliminar un producto
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ], 200);
    }
}
