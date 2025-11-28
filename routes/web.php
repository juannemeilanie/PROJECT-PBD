<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuperadminController;

use App\Http\Controllers\admin\AstokController;
use App\Http\Controllers\admin\AreturController;
use App\Http\Controllers\admin\AbarangController;
use App\Http\Controllers\superadmin\StokController;
use App\Http\Controllers\superadmin\UserController;
use App\Http\Controllers\admin\ApengadaanController;
use App\Http\Controllers\admin\ApenjualanController;
use App\Http\Controllers\superadmin\ReturController;
use App\Http\Controllers\admin\ApenerimaanController;
use App\Http\Controllers\superadmin\BarangController;
use App\Http\Controllers\superadmin\MarginController;
use App\Http\Controllers\superadmin\SatuanController;
use App\Http\Controllers\superadmin\VendorController;
use App\Http\Controllers\superadmin\PengadaanController;
use App\Http\Controllers\superadmin\PenjualanController;
use App\Http\Controllers\superadmin\PenerimaanController;
use App\Http\Controllers\superadmin\DetailPengadaanController;
use App\Http\Controllers\superadmin\DetailPenerimaanController;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::prefix('superadmin')->name('superadmin.')->group(function (){
    Route::get('/dashboard', [SuperadminController::class, 'index'])->name('dashboard');

    Route::controller(UserController::class)->prefix('user')->name('user.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });
    //vendor
    Route::controller(VendorController::class)->prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(MarginController::class)->prefix('margin')->name('margin.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');  
    });
        
    Route::controller(SatuanController::class)->prefix('satuan')->name('satuan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(BarangController::class)->prefix('barang')->name('barang.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });


    //pengadaan
    Route::controller(PengadaanController::class)->prefix('pengadaan')->name('pengadaan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });  

    Route::controller(PenerimaanController::class)->prefix('penerimaan')->name('penerimaan.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(PenjualanController::class)->prefix('penjualan')->name('penjualan.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(ReturController::class)->prefix('retur')->name('retur.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(StokController::class)->prefix('stok')->name('stok.')->group(function(){
        Route::get('/', 'index')->name('index'); 
    });



});
//SUPERADMIN








// ADMIN
Route::prefix('adminn')->name('adminn.')->group(function (){
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::controller(AbarangController::class)->prefix('barang')->name('barang.')->group(function(){
        Route::get('/', 'index')->name('index'); 
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    }); 

    Route::controller(ApengadaanController::class)->prefix('pengadaan')->name('pengadaan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });  

    Route::controller(ApenerimaanController::class)->prefix('penerimaan')->name('penerimaan.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(ApenjualanController::class)->prefix('penjualan')->name('penjualan.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(AreturController::class)->prefix('retur')->name('retur.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::put('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'destroy')->name('destroy');
    });

    Route::controller(AstokController::class)->prefix('stok')->name('stok.')->group(function(){
        Route::get('/', 'index')->name('index'); 
    });
 
});
