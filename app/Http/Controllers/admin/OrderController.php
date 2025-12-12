<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Account;
use App\Helpers\FilterHelper;
use App\Helpers\PaginationHelper;
use App\Helpers\SearchHelper;
use Carbon\Carbon;

class OrderController extends Controller
{
    // [GET] /admin/orders
    public function index(Request $request)
    {
        $filterStatus = FilterHelper::filterOrderStatus($request->query());

        $query = Order::where('deleted', false);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $objectSearch = SearchHelper::handle($request->query());

        if (!empty($objectSearch['regex'])) {
            $query->where(function ($q) use ($objectSearch) {
                $q->where('fullname', 'like', "%{$objectSearch['regex']}%")
                    ->orWhere('phone', 'like', "%{$objectSearch['regex']}%")
                    ->orWhere('address', 'like', "%{$objectSearch['regex']}%");
            });
        }

        $sortKey = $request->sortKey ?? 'created_at';
        $sortValue = $request->sortValue ?? 'desc';

        $query->orderBy($sortKey, $sortValue);

        $countOrders = $query->count();

        $objectPagination = PaginationHelper::handle([
            'limitItems' => 4,
            'currentPage' => 1
        ], $request->query(), $countOrders);

        $orders = $query
            ->skip($objectPagination['skip'])
            ->take($objectPagination['limitItems'])
            ->get();

        foreach ($orders as $order) {
            // Lấy ra thông tin người cập nhật gần nhất
            if (!empty($order->updatedBy)) {
                $updatedByArray = $order->updatedBy;
                $updatedBy = end($updatedByArray);

                if ($updatedBy && isset($updatedBy['account_id'])) {
                    $userUpdated = Account::find($updatedBy['account_id']);
                    if ($userUpdated) {
                        $order->accountFullName = $userUpdated->fullname; // ✅ Đổi từ name -> fullname
                    } else {
                        $order->accountFullName = "Không tồn tại";
                    }
                }
            }
        }

        return view('admin.pages.orders.index', [
            'title' => 'Trang đơn hàng',
            'orders' => $orders,
            'filterStatus' => $filterStatus,
            'query' => $request->query(),
            'keyword' => $objectSearch['keyword'],
            'pagination' => $objectPagination
        ]);
    }

    // [PATCH] /admin/orders/change-status/{status}/{id}
    public function changeStatus($status, $id, Request $request)
    {
        $order = Order::findOrFail($id);

        $updatedBy = $order->updatedBy ?? [];
        $updatedBy[] = [
            'account_id' => $request->currentUser->id,
            'updatedAt' => Carbon::now()
        ];

        $order->status = $status;
        $order->updatedBy = $updatedBy;
        $order->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công');
    }

    // [GET] /admin/orders/detail/{id}
    public function detail(string $id)
    {
        try {
            $order = Order::where('id', $id)
                ->where('deleted', false)
                ->firstOrFail();

            $orderItems = OrderItem::where('order_id', $order->id)->get();

            foreach ($orderItems as $item) {
                $productInfo = Product::where('id', $item->product_id)
                    ->select('title', 'thumbnail')
                    ->first();

                if ($productInfo) {
                    $item->title = $productInfo->title;
                    $item->thumbnail = $productInfo->thumbnail;
                } else {
                    $item->title = "Sản phẩm không tồn tại";
                    $item->thumbnail = "";
                }

                // Calculate price new
                if ($item->discountPercentage > 0) {
                    $item->priceNew = $item->price - ($item->price * $item->discountPercentage / 100);
                } else {
                    $item->priceNew = $item->price;
                }

                $item->totalPrice = $item->priceNew * $item->quantity;
            }

            $order->products = $orderItems;
            $order->totalPrice = $orderItems->sum('totalPrice');

            return view('admin.pages.orders.detail', compact('order'));
        } catch (\Exception $err) {
            $prefixAdmin = config('system.prefix');
            return redirect()->to("/{$prefixAdmin}/orders")
                ->with('error', 'Không tìm thấy đơn hàng');
        }
    }

    // [DELETE] /admin/orders/delete/{id}
    public function delete(string $id, Request $request)
    {
        $order = Order::where('id', $id)->where('deleted', false)->firstOrFail();

        $order->deleted = true;
        $order->deletedBy = [
            'account_id' => $request->currentUser->id,
            'deletedAt' => Carbon::now()
        ];
        $order->save();

        return redirect()->back()->with('success', 'Xoá thành công 1 đơn hàng');
    }
}
