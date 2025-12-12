<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // [GET] /admin/auth/login
    public function login(Request $request)
    {
        $token = $request->cookie('token');

        if ($token) {
            $user = Account::where('token', $token)
                ->where('deleted', false)
                ->first();

            if ($user) {
                return redirect('/admin/products');
            }
        }

        return view('admin.pages.auth.login', [
            'title' => 'Trang đăng nhập'
        ]);
    }

    // [POST] /admin/auth/login
    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Account::where('email', $request->email)
            ->where('deleted', false)
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email không tồn tại');
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()->with('error', 'Mật khẩu không chính xác');
        }

        if ($user->status !== 'active') {
            return redirect()->back()->with('error', 'Tài khoản đã bị khoá');
        }

        if (!$user->token) {
            $user->token = Str::random(60);
            $user->save();
        }

        return redirect('/admin/products')
            ->withCookie(cookie('token', $user->token, 60 * 24 * 30));
    }

    // [GET] /admin/auth/logout
    public function logout(Request $request)
    {
        return redirect('/admin/auth/login')
            ->withCookie(cookie()->forget('token'));
    }
}