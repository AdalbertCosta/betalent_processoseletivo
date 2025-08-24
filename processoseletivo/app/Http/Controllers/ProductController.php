<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function index() { return Product::query()->latest()->paginate(20); }
    public function show(Product $product) { return $product; }

    public function store(ProductRequest $request)
    {
        // TODO: autorizar por role
        $product = Product::create($request->validated());
        return response()->json($product, 201);
    }

    public function update(ProductRequest $request, Product $product)
    {
        // TODO: autorizar por role
        $product->update($request->validated());
        return $product;
    }

    public function destroy(Product $product)
    {
        // TODO: autorizar por role
        $product->delete();
        return response()->noContent();
    }
}
