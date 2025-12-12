<?php

namespace App\Http\Controllers\client;
use App\Http\Controllers\Controller;
use App\Helpers\ProductHelper;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productsFeatured = Product::where('deleted', false)
            ->where('featured', '1')
            ->where('status', 'active')
            ->limit(6)
            ->get();

        $newProductsFeatured = ProductHelper::priceNewProducts($productsFeatured);

        $productsNew = Product::where('deleted', false)
            ->where('status', 'active')
            ->orderBy('position', 'desc')
            ->limit(6)
            ->get();

        $newProductsNew = ProductHelper::priceNewProducts($productsNew);

        // $layoutProductsCategory = ProductCategory::where('deleted', false)
        //     ->where('status', 'active')
        //     ->whereNull('parent_id') 
        //     ->with('children')
        //     ->orderBy('position', 'asc')
        //     ->get();

        return view('client.pages.home.index', [
            'title' => 'Trang chủ',
            'productsFeatured' => $newProductsFeatured,
            'productsNew' => $newProductsNew,
            // 'layoutProductsCategory' => $layoutProductsCategory,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
