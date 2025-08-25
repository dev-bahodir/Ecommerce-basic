<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductService
{
    public function list(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $query->where('stock', '>', 0);

        return $query->paginate(10);
    }
    public function create(array $data)
    {
        return Product::create($data);
    }
    public function update(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }
    public function delete(Product $product)
    {
        $product->delete();
        return true;
    }
}

