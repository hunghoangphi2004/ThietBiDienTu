<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Helpers\CloudinaryHelper;
use GuzzleHttp\Handler\Proxy;
use App\Helpers\FilterHelper;
use App\Helpers\PaginationHelper;
use App\Helpers\SearchHelper;
use Carbon\Carbon;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(Request $request)
    // {
    //     $filterStatus = FilterHelper::filterStatus($request->query());

    //     $query = Product::with('category')
    //         ->where('deleted', false);
    //     // dd($products);
    //     if ($request->status) {
    //         $query->where('status', $request->status);
    //     }

    //     $objectSearch = SearchHelper::handle($request->query());

    //     if (!empty($objectSearch['regex'])) {
    //         $query->where('title', 'like', "%{$objectSearch['regex']}%");
    //     }

    //     $products = $query->get();

    //     return view('admin.pages.products.index', compact('products', 'filterStatus', 'keyword'));
    // }

    public function index(Request $request)
    {
        $filterStatus = FilterHelper::filterStatus($request->query());

        $query = Product::with('category')->where('deleted', false);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $objectSearch = SearchHelper::handle($request->query());

        if (!empty($objectSearch['regex'])) {
            $query->where('title', 'like', "%{$objectSearch['regex']}%");
        }

        $sortKey = $request->sortKey ?? 'position';
        $sortValue = $request->sortValue ?? 'desc';

        $query->orderBy($sortKey, $sortValue);


        $countProducts = $query->count();

        $objectPagination = PaginationHelper::handle([
            'limitItems' => 4,
            'currentPage' => 1
        ], $request->query(), $countProducts);

        $products = $query
            ->skip($objectPagination['skip'])
            ->take($objectPagination['limitItems'])
            ->get();

        return view('admin.pages.products.index', [
            'products' => $products,
            'filterStatus' => $filterStatus,
            'keyword' => $objectSearch['keyword'],
            'pagination' => $objectPagination,
            'query' => $request->query(),
        ]);
    }

    public function changeStatus($status, $id, Request $request)
    {
        $product = Product::findOrFail($id);
        $product->status = $status;
        $product->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công');
    }

    public function changeMulti(Request $request)
    {
        $type = $request->input('type');
        $ids = explode(', ', $request->input('ids', ''));

        switch ($type) {
            case 'active':
                Product::whereIn('id', $ids)
                    ->update(['status' => 'active']);
                session()->flash('success', "Cập nhật trạng thái thành công " . count($ids) . " sản phẩm");
                break;

            case 'inactive':
                Product::whereIn('id', $ids)
                    ->update(['status' => 'inactive']);
                session()->flash('success', "Cập nhật trạng thái thành công " . count($ids) . " sản phẩm");
                break;

            case 'delete-all':
                Product::whereIn('id', $ids)
                    ->update(['deleted' => true]);
                session()->flash('success', "Xóa thành công " . count($ids) . " sản phẩm");
                break;

            case 'change-position':
                foreach ($ids as $item) {
                    [$id, $position] = explode('-', $item);
                    Product::where('id', $id)->update(['position' => (int)$position]);
                }
                session()->flash('success', "Cập nhật vị trí thành công " . count($ids) . " sản phẩm");
                break;

            default:
                break;
        }

        return redirect()->back();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ProductCategory::all();
        return view('admin.pages.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createPost(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096'
        ]);

        $price = (int)$request->price;
        $discount = (int)$request->discount_percentage;
        $stock = (int)$request->stock;

        if ($request->position === "" || $request->position === null) {
            $countProduct = Product::where('deleted', false)->count();
            $position = $countProduct + 1;
        } else {
            $position = (int)$request->position;
        }

        // Upload ảnh
        $upload = CloudinaryHelper::upload($request->file('image'), 'products');

        // Tạo product
        Product::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $price,
            'discount_percentage' => $discount,
            'stock' => $stock,
            'thumbnail' => $upload['secure_url'],
            'status' => 'active',
            'featured' => $request->has('featured') ? true : false,
            'position' => $position,
            'deleted' => false,
            'createdBy' => [
                'account_id' => $request->currentUser->id,
                'createdAt' => Carbon::now()
            ],
            'updatedBy' => [
                [
                    'account_id' => null,
                    'updatedAt' => null
                ]
            ],
            'deletedBy' => null,
        ]);

        $prefixAdmin = config('system.prefix');
        return redirect()->to("/{$prefixAdmin}/products")
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function detail(string $id)
    {
        $product = Product::where('id', $id)->where('deleted', false)->firstOrFail();
        return view('admin.pages.products.detail', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::where('id', $id)->where('deleted', false)->firstOrFail();
        $productCategory = ProductCategory::where('deleted', false)->get();
        return view('admin.pages.products.edit', compact('product', 'productCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function editPatch(Request $request, string $id)
    {
        // Lấy sản phẩm theo id và deleted = false
        $product = Product::where('id', $id)->where('deleted', false)->firstOrFail();

        // Validate dữ liệu
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
        ]);

        // Upload ảnh mới nếu có
        if ($request->hasFile('image')) {
            $upload = CloudinaryHelper::upload($request->file('image'), 'products');
            $product->thumbnail = $upload['secure_url'];
        }

        // Cập nhật các trường khác
        $product->title = $request->title;
        $product->slug = $request->slug ?? Str::slug($request->title);
        $product->category_id = $request->category_id;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_percentage = $request->discount_percentage;
        $product->stock = $request->stock;
        $product->status = $request->status ?? $product->status;
        $product->featured = $request->has('featured') ? true : false;
        $product->position = $request->position ?? 0;

        // Thêm thông tin người cập nhật
        $updatedBy = $product->updatedBy ?? [];
        $updatedBy[] = [
            'account_id' => $request->currentUser->id,
            'updatedAt' => Carbon::now()
        ];
        $product->updatedBy = $updatedBy;

        $product->save();

        // Lưu lại
        $product->save();

        $prefixAdmin = config('system.prefix');
        return redirect()->to("/{$prefixAdmin}/products")
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function delete(string $id)
    {
        $product = Product::where('id', $id)->where('deleted', false)->firstOrFail();
        $product->deleted = true;
        $product->save();
        return redirect()->back()->with('success', 'Xóa sản phẩm thành công!');
    }
}
