<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Helpers\CloudinaryHelper;

class MyAccountController extends Controller
{
    // Hiển thị thông tin cá nhân
    public function index(Request $request)
    {
        $user = $request->currentUser;
        // dd($user);
        return view('admin.pages.my-account.index', [
            'title' => 'Thông tin cá nhân',
            'user' => $user
        ]);
    }

    public function edit(Request $request)
    {
        $user = $request->currentUser;
        return view('admin.pages.my-account.edit', [
            'title' => 'Chỉnh sửa thông tin cá nhân',
            'user' => $user
        ]);
    }

    public function editPatch(Request $request)
    {
        $user = $request->currentUser;

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:accounts,email,' . $user->id,
            'password' => 'nullable|min:6',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
        ]);

        $emailExist = Account::where('email', $request->email)
            ->where('id', '<>', $user->id)
            ->where('deleted', false)
            ->first();

        if ($emailExist) {
            Session::flash('error', "Email {$request->email} đã tồn tại");
            return redirect()->back();
        }

        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->hasFile('avatar')) {
            $upload = CloudinaryHelper::upload($request->file('avatar'), 'accounts');
            $user->avatar = $upload['secure_url'];
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->back();
    }
}
