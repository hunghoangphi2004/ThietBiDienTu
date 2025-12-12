<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\CloudinaryHelper;
use GuzzleHttp\Handler\Proxy;
use App\Helpers\FilterHelper;
use App\Helpers\PaginationHelper;
use App\Helpers\SearchHelper;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $filterStatus = FilterHelper::filterStatus($request->query());

        $query = User::where('deleted', false); 

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $objectSearch = SearchHelper::handle($request->query());

        if (!empty($objectSearch['regex'])) {
            $query->where('fullname', 'like', "%{$objectSearch['regex']}%");
        }

        $sortKey = $request->sortKey ?? 'created_at';
        $sortValue = $request->sortValue ?? 'desc';

        $query->orderBy($sortKey, $sortValue);

        $countAccounts = $query->count();

        $objectPagination = PaginationHelper::handle([
            'limitItems' => 4,
            'currentPage' => 1
        ], $request->query(), $countAccounts);

        $accounts = $query
            ->skip($objectPagination['skip'])
            ->take($objectPagination['limitItems'])
            ->get();

        return view('admin.pages.users.index', [
            'accounts' => $accounts,
            'filterStatus' => $filterStatus,
            'keyword' => $objectSearch['keyword'],
            'pagination' => $objectPagination,
            'query' => $request->query(),
        ]);
    }


    // public function create()
    // {
    //     $roles = Role::where('deleted', false)->get();
    //     return view('admin.pages.accounts.create', compact('roles'));
    // }

    // public function createPost(Request $request)
    // {
    //     $request->validate([
    //         'fullname' => 'required|string|max:255',
    //         'email' => 'required|email|unique:accounts,email',
    //         'password' => 'required|min:6',
    //         'role_id' => 'required|exists:roles,id',
    //         'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    //     ]);

    //     // Upload avatar nếu có
    //     $avatarUrl = null;
    //     if ($request->hasFile('avatar')) {
    //         $upload = CloudinaryHelper::upload($request->file('avatar'), 'accounts');
    //         $avatarUrl = $upload['secure_url'];
    //     }

    //     // Tạo tài khoản
    //     Account::create([
    //         'fullname' => $request->fullname,
    //         'email' => $request->email,
    //         'password' => bcrypt($request->password),
    //         'phone' => $request->phone,
    //         'avatar' => $avatarUrl,
    //         'role_id' => $request->role_id,
    //         'status' => 'active',
    //         'deleted' => false,
    //         'createdBy' => [
    //             'account_id' => $request->currentUser->id,
    //             'createdAt' => Carbon::now()
    //         ],
    //         'updatedBy' => [
    //             [
    //                 'account_id' => null,
    //                 'updatedAt' => null
    //             ]
    //         ],
    //         'deletedBy' => null,
    //     ]);

    //     $prefixAdmin = config('system.prefix');

    //     return redirect()
    //         ->to("/{$prefixAdmin}/accounts")
    //         ->with('success', 'Tạo tài khoản thành công!');
    // }

    // public function changeStatus($status, $id, Request $request)
    // {
    //     $account = Account::findOrFail($id);
    //     $account->status = $status;
    //     $account->save();

    //     return redirect()->back();
    // }

    // public function detail(string $id)
    // {
    //     $account = Account::with('role')->where('id', $id)->where('deleted', false)->firstOrFail();

    //     return view('admin.pages.accounts.detail', compact('account'));
    // }

    // public function edit(string $id)
    // {
    //     $account = Account::where('id', $id)->where('deleted', false)->firstOrFail();
    //     $roles = Role::where('deleted', false)->get();

    //     return view('admin.pages.accounts.edit', compact('account', 'roles'));
    // }

    // public function editPatch(Request $request, string $id)
    // {
    //     $account = Account::where('id', $id)->where('deleted', false)->firstOrFail();

    //     // Validate dữ liệu
    //     $request->validate([
    //         'fullname' => 'required|string|max:255',
    //         'email' => 'required|email|unique:accounts,email,' . $account->id,
    //         'password' => 'nullable|min:6',
    //         'role_id' => 'required|exists:roles,id',
    //         'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    //     ]);

    //     // Upload avatar mới nếu có
    //     if ($request->hasFile('avatar')) {
    //         $upload = CloudinaryHelper::upload($request->file('avatar'), 'accounts');
    //         $account->avatar = $upload['secure_url'];
    //     }

    //     // Cập nhật các trường
    //     $account->fullname = $request->fullname;
    //     $account->email = $request->email;
    //     $account->phone = $request->phone;
    //     $account->role_id = $request->role_id;
    //     $account->status = $request->status ?? $account->status;

    //     if (!empty($request->password)) {
    //         $account->password = bcrypt($request->password);
    //     }

    //     $updatedBy = $account->updatedBy ?? [];
    //     $updatedBy[] = [
    //         'account_id' => $request->currentUser->id,
    //         'updatedAt' => Carbon::now()
    //     ];
    //     $account->updatedBy = $updatedBy;

    //     $account->save();

    //     // dd($account);

    //     $prefixAdmin = config('system.prefix');
    //     return redirect()->to("/{$prefixAdmin}/accounts")
    //         ->with('success', 'Cập nhật tài khoản thành công!');
    // }

    // public function delete(string $id)
    // {
    //     $account = Account::where('id', $id)->where('deleted', false)->firstOrFail();
    //     $account->deleted = true;
    //     $account->save();
    //     return redirect()->back()->with('success', 'Xóa tài khoản thành công!');
    // }
}
