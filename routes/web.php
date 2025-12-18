<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Dashboard\SellerDashboardController;
use App\Http\Controllers\Dashboard\BuyerDashboardController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('home');
});

// Serve images directly from storage without requiring a public symlink
Route::get('/img/{path}', function (Request $request, string $path) {
    $decodedPath = urldecode($path);

    if (Storage::disk('public')->exists($decodedPath)) {
        $mime = Storage::disk('public')->mimeType($decodedPath);
        return response(Storage::disk('public')->get($decodedPath), 200, ['Content-Type' => $mime]);
    }

    if (Storage::disk('local')->exists($decodedPath)) {
        $mime = Storage::disk('local')->mimeType($decodedPath);
        return response(Storage::disk('local')->get($decodedPath), 200, ['Content-Type' => $mime]);
    }

    abort(404);
})->where('path', '.*')->name('img');

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [HomeController::class, 'show'])->name('produk.show');

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/{slug}', [KategoriController::class, 'show'])->name('kategori.show');

Route::middleware(['auth', 'web'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{produk:slug}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{item}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/upload-bukti/{orderId}', [CheckoutController::class, 'uploadBukti'])->name('checkout.uploadBukti');
    Route::post('/checkout/mark-paid/{order}', [CheckoutController::class, 'markPaid'])->name('checkout.markPaid');
    Route::post('/order/{orderItem}/received', [CheckoutController::class, 'markReceived'])->name('order.received');
    Route::post('/order/{orderItem}/rating', [CheckoutController::class, 'rate'])->name('order.rate');
    Route::post('/order/{orderItem}/digital-info', [CheckoutController::class, 'submitDigitalInfo'])->name('order.digitalInfo');
    Route::post('/order/{orderItemId}/upload-item-proof', [CheckoutController::class, 'uploadItemProof'])->name('order.uploadItemProof');

    Route::get('/dashboard/penjual', [SellerDashboardController::class, 'index'])->name('dashboard.seller');
    Route::post('/dashboard/penjual/{orderItemId}/update-tracking', [SellerDashboardController::class, 'updateTracking'])->name('seller.updateTracking');

    Route::get('/dashboard/pembeli', [BuyerDashboardController::class, 'index'])->name('dashboard.buyer');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// basic auth scaffolding routes
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::post('/login', [HomeController::class, 'doLogin']);
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::post('/register', [HomeController::class, 'doRegister']);
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');
