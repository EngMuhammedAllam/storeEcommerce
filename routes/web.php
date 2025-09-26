<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\dashboard\CartController;
use App\Http\Controllers\dashboard\HomeController;
use App\Http\Controllers\dashboard\OrderController;
use App\Http\Controllers\dashboard\PayPalController;
use App\Http\Controllers\dashboard\StripeController;
use App\Http\Controllers\dashboard\ProductController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Http\Controllers\dashboard\CategoryController;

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


// Route::get('/single-product', function(){
//     return view('front.single-product');
// })->name('single.product');



Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/category/show/{id}', [CategoryController::class, 'index'])->name('categories.list');

Route::get('/single-product/show/{id}', [HomeController::class, 'show'])->name('product.show');

Route::get('/products/Show', [ProductController::class, 'index'])->name('products.Show');

//products.index

Route::get('/addToCart/{product}',[ProductController::class, 'addToCart'])->name('cart.add')->middleware('auth');

Route::get('/Add-To-Wish-List/{product}',[WishlistController::class, 'store'])->name('wishlist.add')->middleware('auth');

Route::get('/Remove-Wish-List/{product}',[WishlistController::class, 'destroy'])->name('wishlist.remove')->middleware('auth');

Route::get('/Show-Wish-List',[WishlistController::class, 'index'])->name('wishlist.index')->middleware('auth');

//wishlist.index'
Route::get('/ShowCart', [ProductController::class, 'showCart'])->name('product.showcart')->middleware('auth');

Route::get('/cart-Chekout/{amount}', [ProductController::class, 'Chekout'])->name('cart.Chekout')->middleware('auth');


Route::get('/profile', [ProfileController::class, 'profile'])->name('profile')->middleware('auth');

Route::get('/profile/edit/{id}', [ProfileController::class, 'profileEdit'])->name('profile.edit')->middleware('auth');

Route::post('/profile/update/{id}', [ProfileController::class, 'updateProfile'])->name('profile.update')->middleware('auth');

Route::get('/orders/list', [OrderController::class, 'index'])->name('show.order')->middleware('auth');

Route::get('/ADDToCart/{id}', [CartController::class, 'addToCartFahd'])->name('Add.To.Cart');

Route::post('/charge', [CartController::class, 'charge'])->name('cart.charge')->middleware('auth');

Route::get('/cash', [CartController::class, 'cash'])->name('payment.cash')->middleware('auth');

Route::get('/Show-Cart', [CartController::class, 'ShowCart'])->name('Show.Cart');

Route::get('cart_update_inc/{id}' , [CartController::class , 'cartIncrement'])->name('cart.update.increment');

Route::get('cart_update_dec/{id}' , [CartController::class , 'cartDecrement'])->name('cart.update.decrement');

Route::get('/removeCart/{id}', [CartController::class, 'removeCart'])->name('removeCart');

Route::get('/remove/{id}', [CartController::class, 'remove'])->name('remove');

Route::get('cart_delete/{id}', [CartController::class, 'deleteCart'])->name('cart.delete');



// PayMent

Route::get('go-payment', [PayPalController::class, 'goPayment'])->name('payment.go');

Route::get('payment',[PayPalController::class, 'payment'])->name('payment');

Route::get('cancel',[PayPalController::class, 'cancel'])->name('payment.cancel');

Route::get('payment/success', [PayPalController::class, 'success'])->name('payment.success');

Route::get('stripe', [StripeController::class , 'stripe']);

Route::post('stripe/add', [StripeController::class, 'stripePost'])->name('stripe.post');


// Carts

Route::get('teststs', [ProductController::class, 'cartProduct'])->name('tetsts.cartProduct');



Route::get('retrieve-data', [CartController::class, 'getCart'])->name('.retieve.order');



Route::get('cart-add-muh', [CartController::class , 'cartAddMuh'])->name('cart.add.again');


Route::get('address/userAddress',  [AddressController::class , 'addPage'])->name('Create.Address');



//useraddress
Route::post('address/store',  [AddressController::class , 'storeAddress'])->name('address.store');
Route::post('address/update',  [AddressController::class , 'updateAddress'])->name('address.update');



//address.store