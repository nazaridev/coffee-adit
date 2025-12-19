<?php

use App\Livewire\Customer\Cart;
use App\Livewire\Customer\Home as CustomerHome;
use App\Livewire\Customer\OptionTable;
use App\Livewire\Customer\Order as CustomerOrder;
use App\Livewire\Customer\OrderDetail;
use App\Livewire\Customer\OrderOption;
use App\Livewire\Customer\Payment;
use App\Livewire\Panel\Home;
use App\Livewire\Panel\Menu;
use App\Livewire\Panel\MenuForm;
use App\Livewire\Panel\Order;
use App\Livewire\Panel\OrderConfirm;
use App\Livewire\Panel\ReportRevenue;
use App\Livewire\Panel\ReportRevenueCategory;
use App\Livewire\Panel\ReportRevenueMenu;
use App\Livewire\Panel\TableForm;
use App\Livewire\Panel\Table;
use Illuminate\Support\Facades\Route;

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

Route::prefix("dashboard")->group(function() {
    Route::get("/", Home::class)->name('dashboard');
    Route::get("/menu", Menu::class)->name('dashboard.menu');
    Route::get("/menu/tambah", MenuForm::class)->name('dashboard.menu.tambah');
    Route::get("/menu/{item}", MenuForm::class)->name('dashboard.menu.detail');

    Route::get("/meja", Table::class)->name('dashboard.meja');
    Route::get("/meja/tambah", TableForm::class)->name('dashboard.meja.tambah');
    Route::get("/meja/{table}", TableForm::class)->name('dashboard.meja.detail');
    
    Route::get("/pesanan", Order::class)->name('dashboard.pesanan');
    Route::get("/pesanan/konfirmasi", OrderConfirm::class)->name('dashboard.pesanan.konfirmasi');
    Route::get("/laporan", ReportRevenue::class)->name('dashboard.laporan');
    Route::get("/laporan/menu", ReportRevenueMenu::class)->name('dashboard.laporan.menu');
    Route::get("/laporan/kategori", ReportRevenueCategory::class)->name('dashboard.laporan.kategori');
});

Route::prefix("/")->group(function() {
    Route::get("/", CustomerHome::class)->name('customer.home');
    Route::get("/pesanan", CustomerOrder::class)->name('customer.pesanan');
    Route::get("/cart", Cart::class)->name('customer.cart');
    Route::get("/option", OrderOption::class)->name('customer.option-order');
    Route::get("/pesanan/{order}", OrderDetail::class)->name('customer.pesanan.detail');
    Route::get("/table", OptionTable::class)->name('customer.option-table');
});
