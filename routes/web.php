<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PaymentController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/invoices/lastprices', [ItemController::class, 'lastPrices'])
    ->name('invoices.last-prices');
Route::get('/Mohamed',[AuthController::class , 'register'])->name('register');
Route::post('/store',[AuthController::class , 'store'])->name('store');
Route::get('/login',[AuthController::class , 'login'])->name('login')->middleware('throttle:5,1');;



Route::middleware(['backlogin'])->group(function(){
    //user
    Route::post('/login',[AuthController::class , 'check'])->name('login');
    });
    
    Route::middleware(['checkLogin'])->group(function(){
        Route::get('/', function () {
            return view('welcome');
            })->name('welcome');
            
    Route::post('/logout' , [AuthController::class , 'logout'] )->name('logout');
Route::middleware(['invoice'])->group(function(){
    //invoices
    Route::get('/invoices' , [InvoiceController::class , 'index'])->name('invoices.all');
    Route::post('/invoice.add' , [InvoiceController::class , 'store'])->name('invoice.add');
    Route::get('/invoices/{id}' , [InvoiceController::class , 'show'])->name('invoices.show');
    Route::delete('/invoice',[InvoiceController::class , 'destroy'])->name('invoice.delete');
    Route::put('/invoices/{id}', [InvoiceController::class, 'update'])
    ->name('invoice.update');
    });
    
Route::middleware(['payment'])->group(function(){
    
    //payments
    Route::get('/payments',[PaymentController::class , 'index'])->name('payments');
    Route::post('/payment.add',[PaymentController::class , 'store'])->name('payment.add');
    
});
   
Route::middleware(['admin'])->group(function(){
    //Peremission 
    Route::get('/peremission' , [AuthController::class , 'index'])->name('Peremission.index');
    Route::post('/adduser' , [AuthController::class , 'adduser'])->name('Peremission.adduser');
    Route::put('/updateuser' , [AuthController::class , 'updateuser'])->name('peremission.updateuser');
    Route::post('/forcelogout/{id}' , [AuthController::class , 'forcelogout'])->name('forcelogout');
    Route::post('/deleteuser/{id}' , [AuthController::class , 'deleteuser'])->name('deleteuser');

    });


//items
Route::get('/items' , [ItemController::class , 'index'])->name('items.all');
Route::post('/item.add', [ItemController::class , 'store'])->name('item.add');
Route::get('/search.items' , [ItemController::class , 'search'])->name('items.search');
Route::get('/invoices/lastprices', [ItemController::class, 'lastPrices'])
    ->name('invoices.last-prices');

Route::put('/item.edit',[ItemController::class , 'update'])->name('item.update');
Route::get('/items.invoices/{id}' , [ItemController::class , 'item_invoices'])->name('items.invoices');
Route::get('/items.invoices.customer/{id}/{customer_id}' , [ItemController::class , 'item_invoices_customers'])->name('items.invoices.customers');
    
    
    
    //customers
    Route::get('/customers' , [CustomerController::class , 'index'])->name('customers.all');
    Route::post('/customer.add',[CustomerController::class , 'store'])->name('customers.add');
    Route::get('/search.customers' , [CustomerController::class , 'search'])->name('customers.search');
    Route::put('/customer.update' , [CustomerController::class , 'update'])->name('customer.update');
    Route::get('/customer/{id}',[CustomerController::class , 'show'])->name('customer.details');
    
    
    });

Route::get('/invoice/show/{id}', [InvoiceController::class , 'show_invoice'])->name('invoice.show');

Route::get('/invoice/pdf/{id}', [InvoiceController::class , 'pdf'])->name('invoice.pdf');
