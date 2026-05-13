<?php

use Illuminate\Support\Facades\Route;
// Admin
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DashboardController;
// Frontend
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\MyOrderController;
use App\Http\Controllers\Frontend\ChatbotController;
use App\Http\Controllers\Frontend\PolicyController;
/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/api/chatbot', [ChatbotController::class, 'handle']);
// Sản phẩm
Route::get('/san-pham', [FrontendProductController::class, 'index'])->name('products.index');
Route::get('/search-ajax', [FrontendProductController::class, 'ajaxSearch'])->name('products.search-ajax');
Route::get('/danh-muc/{slug}', [FrontendProductController::class, 'category'])->name('products.category');
Route::get('/san-pham/{slug}', [FrontendProductController::class, 'show'])->name('products.show');
Route::post('/san-pham/{id}/binh-luan', [FrontendProductController::class, 'storeComment'])->name('products.comment')->middleware('auth');


// Giỏ hàng (session-based, không cần auth)
Route::prefix('gio-hang')->name('cart.')->group(function () {
    Route::get('/',       [CartController::class, 'index'])->name('index');
    Route::post('/them',  [CartController::class, 'add'])->name('add');
    Route::post('/cap-nhat', [CartController::class, 'update'])->name('update');
    Route::post('/xoa',  [CartController::class, 'remove'])->name('remove');
    Route::get('/xoa-het', [CartController::class, 'clear'])->name('clear');
});

// Đặt hàng / Checkout
Route::prefix('dat-hang')->name('checkout.')->group(function () {
    Route::get('/',                      [CheckoutController::class, 'index'])->name('index');
    Route::post('/check-coupon',         [CheckoutController::class, 'checkCoupon'])->name('coupon.check');
    Route::post('/',                     [CheckoutController::class, 'store'])->name('store');
    Route::get('/thanh-cong/{code}',     [CheckoutController::class, 'success'])->name('success');
    Route::get('/vnpay/{orderId}',       [CheckoutController::class, 'vnpayCreate'])->name('vnpay.create')->middleware('auth');
    Route::get('/vnpay-return',          [CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');
});

// Đơn hàng của tôi (yêu cầu đăng nhập)
Route::middleware('auth')->group(function () {
    Route::prefix('don-hang-cua-toi')->name('my-orders.')->group(function () {
        Route::get('/',       [MyOrderController::class, 'index'])->name('index');
        Route::get('/{code}', [MyOrderController::class, 'show'])->name('show');
        Route::post('/{code}/binh-luan', [MyOrderController::class, 'storeComment'])->name('comment');
    });

    Route::get('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('profile.update');
});

// Tin tức
Route::get('/tin-tuc', [App\Http\Controllers\Frontend\NewsController::class, 'index'])->name('news.index');
Route::get('/tin-tuc/{slug}', [App\Http\Controllers\Frontend\NewsController::class, 'show'])->name('news.show');

// Khuyến mại
Route::get('/khuyen-mai', [App\Http\Controllers\Frontend\PromotionController::class, 'index'])->name('promotions.index');

// Liên hệ
Route::get('/lien-he', [App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact.index');
Route::post('/lien-he', [App\Http\Controllers\Frontend\ContactController::class, 'store'])->name('contact.store');


Route::prefix('chinh-sach')->group(function () {
    Route::get('/bao-hanh', [PolicyController::class, 'baoHanh'])->name('policy.baohanh');
    Route::get('/doi-tra', [PolicyController::class, 'doiTra'])->name('policy.doitra');
    Route::get('/van-chuyen', [PolicyController::class, 'vanChuyen'])->name('policy.vanchuyen');
    Route::get('/thanh-toan', [PolicyController::class, 'thanhToan'])->name('policy.thanhtoan');
    Route::get('/huong-dan-mua-hang', [PolicyController::class, 'huongDan'])->name('policy.huongdan');
    Route::get('/bao-mat', [PolicyController::class, 'baoMat'])->name('policy.baomat');
});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');

    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes - RBAC
|--------------------------------------------------------------------------
| Middleware kiểm tra quyền được xử lý trong CheckPermission.php
| Admin (role=admin) luôn bypass tất cả các permission check.
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.access'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ===== BANNERS =====
    Route::resource('banners', BannerController::class)
        ->except(['show'])
        ->middleware('permission:banners.view');

    // ===== CATEGORIES =====
    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->middleware('permission:categories.view');

    // ===== BRANDS =====
    Route::resource('brands', BrandController::class)
        ->except(['show'])
        ->middleware('permission:brands.view');

    // ===== PRODUCTS =====
    Route::resource('products', ProductController::class)
        ->except(['show'])
        ->middleware('permission:products.view');

    // ===== ORDERS =====
    Route::get('orders',                        [OrderController::class, 'index'])->name('orders.index')->middleware('permission:orders.view');
    Route::get('orders/{order}',                [OrderController::class, 'show'])->name('orders.show')->middleware('permission:orders.view');
    Route::patch('orders/{order}/status',       [OrderController::class, 'updateStatus'])->name('orders.update-status')->middleware('permission:orders.update_status');
    Route::delete('orders/{order}',             [OrderController::class, 'destroy'])->name('orders.destroy')->middleware('permission:orders.delete');

    // ===== USERS =====
    Route::resource('users', UserController::class)
        ->except(['show'])
        ->middleware('permission:users.view');

    // ===== ROLES & PERMISSIONS =====
    Route::resource('roles', RoleController::class)
        ->except(['show'])
        ->middleware('permission:roles.view');

    // ===== PROMOTIONS =====
    Route::resource('promotions', PromotionController::class)
        ->except(['show'])
        ->middleware('permission:promotions.view');

    // ===== POSTS =====
    Route::resource('posts', PostController::class)
        ->except(['show'])
        ->middleware('permission:posts.view');

    // ===== SETTINGS =====
    Route::get('settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings',  [SettingController::class, 'update'])->name('settings.update');
});
