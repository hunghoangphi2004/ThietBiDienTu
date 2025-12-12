<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cart;
use App\Models\ForgotPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;

class UserController extends Controller
{
    // [GET] /user/register
    public function register()
    {
        return view('client.pages.user.register', ['title' => 'Đăng ký tài khoản']);
    }

    // [POST] /user/register
    public function registerPost(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $tokenUser = Str::random(60);
        $user->tokenUser = $tokenUser;
        $user->save();

        Cookie::queue('tokenUser', $tokenUser, 60 * 24 * 30); // 30 ngày

        return redirect('/');
    }

    // [GET] /user/login
    public function login()
    {
        return view('client.pages.user.login', ['title' => 'Đăng nhập tài khoản']);
    }

    // [POST] /user/login
    public function loginPost(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email không tồn tại');
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()->with('error', 'Sai mật khẩu');
        }

        // Lấy cart của user
        $cart = Cart::where('user_id', $user->id)->first();
        if ($cart) {
            Cookie::queue('cartId', $cart->id, 60 * 24 * 30);
        } elseif ($request->cookie('cartId')) {
            Cart::where('id', $request->cookie('cartId'))->update(['user_id' => $user->id]);
        }

        Cookie::queue('tokenUser', $user->tokenUser, 60 * 24 * 30);
        return redirect('/');
    }

    // [GET] /user/logout
    public function logout()
    {
        Cookie::queue(Cookie::forget('tokenUser'));
        // Cookie::queue(Cookie::forget('cartId'));
        return redirect('/');
    }

    // [GET] /user/password/forgot
    public function forgotPassword()
    {
        return view('client.pages.user.forgot-password', ['title' => 'Lấy lại mật khẩu']);
    }

    // [POST] /user/password/forgot
    public function forgotPasswordPost(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email không tồn tại');
        }

        $otp = rand(100000, 999999);

        ForgotPassword::create([
            'email'    => $request->email,
            'otp'      => $otp,
            'expireAt' => now()->addMinutes(3),
        ]);

        // Gửi email OTP
        Mail::raw("Mã otp để lấy lại mật khẩu là $otp. Thời hạn 3 phút", function ($message) use ($request) {
            $message->to($request->email)->subject('Mã OTP xác minh lấy lại mật khẩu');
        });

        return redirect('/user/password/otp?email=' . urlencode($request->email));
    }

    // [GET] /user/password/otp
    public function otpPassword(Request $request)
    {
        return view('client.pages.user.otp-password', [
            'title' => 'Nhập mã OTP',
            'email' => $request->email
        ]);
    }

    // [POST] /user/password/otp
    public function otpPasswordPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|numeric',
        ]);

        $email = $request->input('email');
        $otp   = $request->input('otp');

        // Tìm OTP trong DB
        $otpRecord = ForgotPassword::where('email', $email)
            ->where('otp', $otp)
            ->first();

        if (!$otpRecord) {
            return redirect()->back()->with('error', 'OTP không hợp lệ');
        }

        // Lấy user theo email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Người dùng không tồn tại');
        }

        Cookie::queue('tokenUser', $user->tokenUser, 60, null, null, false, true);

        // Redirect sang trang reset password
        return redirect('/user/password/reset');
    }

    // [GET] /user/password/reset
    public function resetPassword()
    {
        return view('client.pages.user.reset-password', ['title' => 'Đặt lại mật khẩu']);
    }

    // [POST] /user/password/reset
    public function resetPasswordPost(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $tokenUser = $request->cookie('tokenUser');
        $user = User::where('tokenUser', $tokenUser)->first();

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect('/')->with('success', 'Đổi mật khẩu thành công');
    }

    // [GET] /user/info
    public function info()
    {
        return view('client.pages.user.info', ['title' => 'Thông tin tài khoản']);
    }
}
