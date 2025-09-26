<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserAddresssController;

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

Route::group(['middleware' => 'PreventBackHistory'], function () {
        Route::get('/Admin', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('admin');
        Route::get('Setting' , [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('dashboard.setting');
        Route::post('Setting/{setting}/update' , [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('dashboard.settings.update');

        // users crud
        Route::get('users' , [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.show');
        Route::post('users/store' , [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::get('users/edit/{id}' , [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('users/update/{id}' , [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::get('users/{id}' , [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.delete');



        // categories crud
        Route::get('categories/show' , [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.show');
        Route::post('categories/store' , [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/edit/{id}' , [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/update/{id}' , [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::get('categories/{id}' , [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.delete');


        // products crud
        Route::get('products/show' , [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.show');
        Route::get('products/create' , [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
        Route::post('products/store' , [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
        Route::get('products/edit/{id}' , [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/update/{id}' , [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
        Route::get('products/{id}' , [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.delete');

        // Orders crud  
        Route::get('orders/show' , [OrderController::class, 'index'])->name('orders.show');
        Route::get('order/single-order/{id}' , [OrderController::class, 'singleOrder'])->name('orders.single-order');
        Route::get('orders/delete/{id}' , [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.delete');

        //orders active
        Route::post('order/confirm/{id}' , [OrderController::class, 'confirm'])->name('order.confirm');
        Route::get('order/reject/{id}' , [OrderController::class, 'reject'])->name('reject.order');

        // Orders crud  
        Route::get('addresses/show' ,  [UserAddresssController::class, 'index'])->name('addresses.show');
        Route::get('addresses/edite/{id}' , [UserAddresssController::class, 'edit'])->name('addresses.edit');
        Route::put('addresses/update/{id}' , [UserAddresssController::class, 'update'])->name('admin.address.update');
        Route::get('addresses/delete/{id}' , [UserAddresssController::class, 'destroy'])->name('addresses.delete');

        //delivery Crud
        Route::get('delivery/show' ,  [DeliveryController::class, 'index'])->name('delivery.show');
        Route::post('delivery/store' , [DeliveryController::class, 'store'])->name('admin.delivery.store');
        Route::post('delivery/update/{id}' , [DeliveryController::class, 'update'])->name('admin.delivery.update');
        Route::get('delivery/delete/{id}' , [DeliveryController::class, 'destroy'])->name('delivery.delete');

        

});


