<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\ProductCategoryController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\AccountController;
use App\Http\Controllers\admin\MyAccountController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\client\HomeController;
use App\Http\Controllers\client\ProductController as ClientProductController;
use App\Http\Controllers\client\CartController;
use App\Http\Controllers\client\CheckoutController;
use App\Http\Controllers\client\UserController;
use App\Http\Controllers\client\SearchController;
use App\Http\Controllers\admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Mail;

$prefixAdmin = config('system.prefix');

Route::get('/test-mail', function () {
    Mail::raw("Test gửi email thành công!", function ($message) {
        $message->to("nhph9102004@gmail.com")->subject("Test");
    });

    return "OK";
});

Route::get('/checkout/vnpay_return', [CheckoutController::class, 'vnpayReturn']);
Route::get('/search', [SearchController::class, 'index']);

//Auth
Route::get($prefixAdmin . '/auth/login', [AuthController::class, 'login']);
Route::post($prefixAdmin . '/auth/login', [AuthController::class, 'loginPost']);
Route::get($prefixAdmin . '/auth/logout', [AuthController::class, 'logout']);


Route::middleware(['cart', 'user'])->group(function () {
    // Home
    Route::get('/', [HomeController::class, 'index']);

    // Products
    Route::get('/products', [ClientProductController::class, 'index']);
    Route::get('/products/detail/{slug}', [ClientProductController::class, 'detail']);
    Route::get('/products/{slugCategory}', [ClientProductController::class, 'category']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{productId}', [CartController::class, 'addPost']);
    Route::get('/cart/update/{productId}/{quantity}', [CartController::class, 'update']);
    Route::delete('/cart/delete/{productId}', [CartController::class, 'delete']);

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout/order', [CheckoutController::class, 'order']);
    Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success']);

    // User login/register
    Route::get('/user/register', [UserController::class, 'register']);
    Route::post('/user/register', [UserController::class, 'registerPost']);
    Route::get('/user/login', [UserController::class, 'login']);
    Route::post('/user/login', [UserController::class, 'loginPost']);
    Route::get('/user/logout', [UserController::class, 'logout']);
    Route::get('/user/password/forgot', [UserController::class, 'forgotPassword']);
    Route::post('/user/password/forgot', [UserController::class, 'forgotPasswordPost']);
    Route::get('/user/password/otp', [UserController::class, 'otpPassword']);
    Route::post('/user/password/otp', [UserController::class, 'otpPasswordPost']);
    Route::get('/user/password/reset', [UserController::class, 'resetPassword']);
    Route::post('/user/password/reset', [UserController::class, 'resetPasswordPost']);
    Route::get('/user/info', [UserController::class, 'info']);
});



//admin
Route::middleware(['require.auth'])->group(function () use ($prefixAdmin) {

    //My Account
    Route::get($prefixAdmin . '/my-account', [MyAccountController::class, 'index']);
    Route::get($prefixAdmin . '/my-account/edit', [MyAccountController::class, 'edit']);
    Route::patch($prefixAdmin . '/my-account/edit', [MyAccountController::class, 'editpatch']);

    // Products
    Route::get($prefixAdmin . '/products', [ProductController::class, 'index']);
    Route::get($prefixAdmin . '/products/detail/{id}', [ProductController::class, 'detail']);
    Route::get($prefixAdmin . '/products/create', [ProductController::class, 'create']);
    Route::post($prefixAdmin . '/products/create', [ProductController::class, 'createPost']);
    Route::get($prefixAdmin . '/products/edit/{id}', [ProductController::class, 'edit']);
    Route::patch($prefixAdmin . '/products/edit/{id}', [ProductController::class, 'editPatch']);
    Route::delete($prefixAdmin . '/products/delete/{id}', [ProductController::class, 'delete']);
    Route::patch($prefixAdmin . '/products/change-multi', [ProductController::class, 'changeMulti']);
    Route::patch($prefixAdmin . '/products/change-status/{status}/{id}', [ProductController::class, 'changeStatus']);

    // Categories
    Route::get($prefixAdmin . '/categories', [ProductCategoryController::class, 'index']);
    Route::get($prefixAdmin . '/categories/detail/{id}', [ProductCategoryController::class, 'detail']);
    Route::get($prefixAdmin . '/categories/create', [ProductCategoryController::class, 'create']);
    Route::post($prefixAdmin . '/categories/create', [ProductCategoryController::class, 'createPost']);
    Route::get($prefixAdmin . '/categories/edit/{id}', [ProductCategoryController::class, 'edit']);
    Route::patch($prefixAdmin . '/categories/edit/{id}', [ProductCategoryController::class, 'editPatch']);
    Route::delete($prefixAdmin . '/categories/delete/{id}', [ProductCategoryController::class, 'delete']);
    Route::patch($prefixAdmin . '/categories/change-status/{status}/{id}', [ProductCategoryController::class, 'changeStatus']);

    // Roles
    Route::get($prefixAdmin . '/roles', [RoleController::class, 'index']);
    Route::get($prefixAdmin . '/roles/create', [RoleController::class, 'create']);
    Route::post($prefixAdmin . '/roles/create', [RoleController::class, 'createPost']);
    Route::get($prefixAdmin . '/roles/edit/{id}', [RoleController::class, 'edit']);
    Route::patch($prefixAdmin . '/roles/edit/{id}', [RoleController::class, 'editPatch']);
    Route::delete($prefixAdmin . '/roles/delete/{id}', [RoleController::class, 'delete']);
    Route::get($prefixAdmin . '/roles/permissions', [RoleController::class, 'permissions']);
    Route::patch($prefixAdmin . '/roles/permissions', [RoleController::class, 'permissionsPatch']);

    // Accounts
    Route::get($prefixAdmin . '/accounts', [AccountController::class, 'index']);
    Route::get($prefixAdmin . '/accounts/create', [AccountController::class, 'create']);
    Route::post($prefixAdmin . '/accounts/create', [AccountController::class, 'createPost']);
    Route::get($prefixAdmin . '/accounts/detail/{id}', [AccountController::class, 'detail']);
    Route::get($prefixAdmin . '/accounts/edit/{id}', [AccountController::class, 'edit']);
    Route::patch($prefixAdmin . '/accounts/edit/{id}', [AccountController::class, 'editPatch']);
    Route::delete($prefixAdmin . '/accounts/delete/{id}', [AccountController::class, 'delete']);
    Route::patch($prefixAdmin . '/accounts/change-status/{status}/{id}', [AccountController::class, 'changeStatus']);

    // Users
    Route::get($prefixAdmin . '/users', [AdminUserController::class, 'index']);

    Route::get($prefixAdmin . '/orders', [OrderController::class, 'index']);
    Route::post($prefixAdmin . '/orders/change-status/{status}/{id}', [OrderController::class, 'changeStatus']);
    Route::get($prefixAdmin . '/orders/detail/{id}', [OrderController::class, 'detail']);
    Route::delete($prefixAdmin . '/orders/delete/{id}', [OrderController::class, 'delete']);
});

// Route::middleware(['cart'])->group(function () {
//     Route::get('/', [HomeController::class, 'index']);
//     Route::get('/products', [ClientProductController::class, 'index']);
//     Route::get('/products/detail/{slug}', [ClientProductController::class, 'detail']);
//     Route::get('/products/{slugCategory}', [ClientProductController::class, 'category']);

//     // CART ROUTES
//     Route::get('/cart', [CartController::class, 'index']);
//     Route::post('/cart/add/{productId}', [CartController::class, 'addPost']);
//     Route::get('/cart/update/{productId}/{quantity}', [CartController::class, 'update']);
//     Route::delete('/cart/delete/{productId}', [CartController::class, 'delete']);

//     Route::get('/checkout', [CheckoutController::class, 'index']);
//     Route::post('/checkout/order', [CheckoutController::class, 'order']);
//     Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success']);
// });

Route::get('/upload', [FileUploadController::class, 'showUploadForm'])->name('upload.form');
Route::post('/upload', [FileUploadController::class, 'storeUploads'])->name('upload.store');
