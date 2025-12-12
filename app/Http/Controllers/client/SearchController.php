<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Helpers\ProductHelper;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('keyword');
        $newProducts = [];

        if (!empty($keyword)) {
            $products = Product::where('deleted', false)
                ->where('status', 'active')
                ->where('title', 'LIKE', '%' . $keyword . '%')
                ->get();

            $newProducts = ProductHelper::priceNewProducts($products);
        }

        return view('client.pages.search.index', [
            'title' => 'Kết quả tìm kiếm',
            'keyword' => $keyword,
            'products' => $newProducts
        ]);
    }
}
