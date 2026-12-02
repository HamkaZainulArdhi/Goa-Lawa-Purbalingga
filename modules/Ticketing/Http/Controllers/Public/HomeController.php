<?php

namespace Modules\Ticketing\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Modules\Ticketing\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $products = Product::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('ticketing::public.home', [
            'products' => $products,
        ]);
    }
}
