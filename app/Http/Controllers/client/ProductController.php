<?php


namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Helpers\ProductHelper;
use App\Helpers\ProductCategoryHelper;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * [GET] /products - Danh sách sản phẩm
     */
    public function index()
    {
        $products = Product::where('status', 'active')
            ->where('deleted', false)
            ->orderBy('position', 'desc')
            ->get();

        $newProducts = ProductHelper::priceNewProducts($products);

        return view('client.pages.products.index', [
            'title' => 'Trang danh sách sản phẩm',
            'products' => $newProducts
        ]);
    }

    /**
     * [GET] /products/detail/{slug} - Chi tiết sản phẩm
     */
    public function detail($slug)
    {
        try {
            $product = Product::where('deleted', false)
                ->where('slug', $slug)
                ->where('status', 'active')
                ->firstOrFail();

            // Lấy thông tin danh mục
            if ($product->category_id) {
                $category = ProductCategory::where('id', $product->category_id)
                    ->where('status', 'active')
                    ->where('deleted', false)
                    ->first();
                
                $product->category = $category;
            }

            // Tính giá mới
            $product->priceNew = ProductHelper::priceNewProduct($product);

            return view('client.pages.products.detail', [
                'title' => 'Chi tiết sản phẩm',
                'product' => $product
            ]);
        } catch (\Exception $e) {
            return redirect('/products');
        }
    }

    /**
     * [GET] /products/{slugCategory} - Sản phẩm theo danh mục
     */
    public function category($slugCategory)
    {
        $category = ProductCategory::where('slug', $slugCategory)
            ->where('deleted', false)
            ->first();

        if (!$category) {
            return redirect('/products');
        }

        // Lấy danh sách danh mục con
        $listSubCategory = ProductCategoryHelper::getSubCategory($category->id);
        $listSubCategoryIds = $listSubCategory->pluck('id')->toArray();

        // Lấy sản phẩm thuộc danh mục và các danh mục con
        $productsByCategory = Product::whereIn('category_id', array_merge([$category->id], $listSubCategoryIds))
            ->where('status', 'active')
            ->where('deleted', false)
            ->orderBy('position', 'desc')
            ->get();

        $newProducts = ProductHelper::priceNewProducts($productsByCategory);

        return view('client.pages.products.index', [
            'title' => $category->title,
            'products' => $newProducts
        ]);
    }
}