<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('index');
});
Route::get('/register', function () {
    return view('register');
})->name('register');
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::get('/signup', [AuthController::class, 'showSignup']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
use App\Http\Controllers\PasswordResetController;
Route::get('/password/email', [PasswordResetController::class, 'showEmailForm']);
Route::post('/password/reset', [PasswordResetController::class, 'sendResetLink']);

Route::get('/password/new', [PasswordResetController::class, 'showNewPasswordForm']);
Route::post('/password/update', [PasswordResetController::class, 'updatePassword']);

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/product', function () {
    return view('product');
})->name('product');

Route::get('/membership', function () {
    return view('membership');
})->name('membership');
Route::get('/joinmembership', function () {
    return view('joinmembership');
})->name('joinmembership');
Route::get('/singleproduct', function () {
    return view('singleproduct');
})->name('singleproduct');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/cart', function () {
    return view('cart');
})->name('cart');
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

use App\Http\Controllers\ProductController;

Route::get('/productsadmin/createbyadmin', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');





Route::get('/product', [ProductController::class, 'showAllProducts'])->name('products.showAll');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/', [ProductController::class, 'homeproducts'])->name('products.showAll');

use App\Http\Controllers\ContactController;

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
use App\Http\Controllers\CartController;

Route::post('/add-to-cart', [CartController::class, 'add'])->name('cart.add');

Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
// web.php
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

use App\Http\Controllers\MembershipController;

Route::get('/joinmembership', [MembershipController::class, 'showForm']);
Route::post('/joinmembership', [MembershipController::class, 'processSubscription'])->name('membership.subscribe');
use App\Http\Controllers\OrderController;

Route::get('/checkout', [OrderController::class, 'showCheckout'])->name('checkout');
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

Route::get('/order/success', function () {
    return view('confirm');  // Create this view for order confirmation
})->name('order.success');
Route::get('/confermed', function () {
    return view('confermation');
})->name('confermation');

use App\Http\Controllers\AdminController;

Route::get('/admin/dashboard', [AdminController::class, 'showDashboard'])->middleware('auth');

Route::get('/admin$update', [ProductController::class, 'inventoryView'])->name('admin.dashboard');
Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
Route::get('/admin/update', function () {
    return view('update');
})->name('confermation');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/productsadmin/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
use App\Http\Controllers\UserController;
Route::get('/admin/usermanage', [UserController::class, 'index'])->name('admin.usermanage');
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

Route::post('/admin/products/{id}/approve', [UserController::class, 'approve'])->name('admin.products.approve');
Route::get('/admin/status', [UserController::class, 'statusView'])->name('status');
Route::get('/admin/orders/report', [OrderController::class, 'showReportForm'])->name('orders.report');
Route::get('/admin/orders/report/download', [OrderController::class, 'downloadOrderReport'])->name('orders.report.download');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

use App\Http\Controllers\FeedbackController;

Route::middleware('auth')->post('/products/{id}/feedback', [FeedbackController::class, 'store'])->name('feedback.store');


Route::post('/confermed', [OrderController::class, 'confirmOrder'])->name('order.confirm');
