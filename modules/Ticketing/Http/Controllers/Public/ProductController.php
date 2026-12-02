<?php

namespace Modules\Ticketing\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Modules\Ticketing\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('ticketing::public.products.index', [
            'products' => $products,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active && ! $product->trashed(), 404);

        return view('ticketing::public.products.show', [
            'product' => $product,
        ]);
    }
}
