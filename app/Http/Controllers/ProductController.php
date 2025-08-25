<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $service;
    public function __construct(ProductService $service)
    {
        $this->service = $service;

        $this->middleware(function ($request, $next) {
            if (in_array($request->method(), ['POST', 'PUT', 'DELETE'])) {
                if (auth()->user()->role !== 'admin') {
                    return response()->json(['error' => 'Unauthorized.'], 403);
                }
            }
            return $next($request);
        });
    }

    //Mahsulotlarni olish
    public function index(Request $request)
    {
        return response()->json($this->service->list($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    //Yangi mahsulot qo‘shish
    public function store(StoreProductRequest $request)
    {
        $product = $this->service->create($request->validated());
        return response()->json($product, 201);
    }
    /**
     * Update the specified resource in storage.
     */
    //Mahsulotni yangilash
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->service->update($product, $request->validated());
        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    //Mahsulotni o‘chirish
    public function destroy(Product $product)
    {
        $this->service->delete($product);
        return response()->json(['message' => 'Mahsulot ochirildi'], 200);
    }

    //Bitta mahsulotni olish
    public function show(string $id)
    {
        return Product::findOrFail($id);
    }
}
