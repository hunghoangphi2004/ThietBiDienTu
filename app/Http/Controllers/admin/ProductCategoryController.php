<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Helpers\FilterHelper;
use App\Helpers\PaginationHelper;
use App\Helpers\SearchHelper;
use App\Helpers\CloudinaryHelper;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filterStatus = FilterHelper::filterStatus($request->query());

        $query = ProductCategory::where('deleted', false);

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

        $countCategories = $query->count();
        $objectPagination = PaginationHelper::handle([
            'limitItems' => 4,
            'currentPage' => 1
        ], $request->query(), $countCategories);

        $categories = $query
            ->skip($objectPagination['skip'])
            ->take($objectPagination['limitItems'])
            ->get();

        return view('admin.pages.categories.index', [
            'records' => $categories,
            'filterStatus' => $filterStatus,
            'keyword' => $objectSearch['keyword'],
            'pagination' => $objectPagination,
            'query' => $request->query(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ProductCategory::where('deleted', false)->get();
        return view('admin.pages.categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createPost(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'title' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:active,inactive',
            'position' => 'nullable|integer',
            'parent_id' => 'nullable|exists:product_categories,id',
            'slug' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        // Xử lý position nếu chưa nhập
        if ($request->position === "" || $request->position === null) {
            $countCategory = ProductCategory::where('deleted', false)->count();
            $position = $countCategory + 1;
        } else {
            $position = (int)$request->position;
        }

        // Upload thumbnail nếu có
        $thumbnailUrl = null;
        if ($request->hasFile('thumbnail')) {
            $upload = CloudinaryHelper::upload($request->file('thumbnail'), 'categories');
            $thumbnailUrl = $upload['secure_url'];
        }

        // Tạo danh mục
        ProductCategory::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'parent_id' => $request->parent_id,
            'description' => $request->description,
            'thumbnail' => $thumbnailUrl,
            'status' => $request->status,
            'position' => $position,
            'deleted' => false,
        ]);

        $prefixAdmin = config('system.prefix');
        return redirect()->to("/{$prefixAdmin}/categories")
            ->with('success', 'Thêm danh mục thành công!');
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
        $category = ProductCategory::where('id', $id)
            ->where('deleted', false)
            ->firstOrFail();
        // dd($category->toArray());
        $records = ProductCategory::where('deleted', false)
            ->where('id', '!=', $id)
            ->orderBy('title')
            ->get();

        $tree = $this->buildTree($records);

        return view('admin.pages.categories.edit', [
            'category' => $category,
            'records' => $tree,
        ]);
    }

    public function editPatch(Request $request, string $id)
    {
        // dd($request->all());
        $category = ProductCategory::where('id', $id)
            ->where('deleted', false)
            ->firstOrFail();

        $request->validate([
            'title' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:active,inactive',
            'parent_id' => 'nullable|exists:product_categories,id',
            'position' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        // Upload thumbnail nếu có
        if ($request->hasFile('thumbnail')) {
            $upload = CloudinaryHelper::upload($request->file('thumbnail'), 'categories');
            $category->thumbnail = $upload['secure_url'];
        }

        // Cập nhật dữ liệu
        $category->title = $request->title;
        $category->slug = $request->slug ?? Str::slug($request->title);
        $category->parent_id = $request->parent_id;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->position = $request->position ?? $category->position;

        $category->save();

        $prefixAdmin = config('system.prefix');
        return redirect()->to("/{$prefixAdmin}/categories")
            ->with('success', 'Cập nhật danh mục thành công!');
    }



    private function buildTree($items, $parentId = null)
    {
        $branch = [];

        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $children = $this->buildTree($items, $item->id);

                if ($children) {
                    $item->children = $children;
                } else {
                    $item->children = [];
                }

                $branch[] = $item;
            }
        }

        return $branch;
    }

    public function detail(string $id)
    {
        $category = ProductCategory::where('id', $id)->where('deleted', false)->firstOrFail();
        return view('admin.pages.categories.detail', compact('category'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id)
    {
        $category = ProductCategory::where('id', $id)->where('deleted', false)->firstOrFail();
        $category->deleted = true;
        $category->save();
        return redirect()->back()->with('success', 'Xóa danh mục thành công!');
    }
}
