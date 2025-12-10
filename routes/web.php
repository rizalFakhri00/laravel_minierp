<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\WarehouseController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {return view('dashboard');})->name('dashboard');
    
    Route::get('/{depart}/make-pr', action: [PurchaseRequestController::class, 'showMakePurchaseRequest'])
    ->name('showMakePurchaseRequest');
    
    Route::post('/{depart}/make-pr', [PurchaseRequestController::class, 'store'])
    ->name('purchaseRequest.store');

    Route::delete('/purchase-requests/{id}', [PurchaseRequestController::class, 'destroy'])
    ->name('purchaseRequest.destroy');



    
    // routes/web.php
    Route::middleware('job:manager')->group(function () {
        
        Route::get('/{depart}/approve-pr', action: [PurchaseRequestController::class, 'showApprovePurchaseRequest'])->name('showApprovePurchaseRequest');
        Route::patch('/purchase-request/{id}/approve',[PurchaseRequestController::class, 'approve'])->name('purchaseRequest.approve');
        Route::patch('/purchase-request/{id}/reject',[PurchaseRequestController::class, 'reject'])->name('purchaseRequest.reject');
        
    });
    
    Route::middleware('department:purchasing')->group(function () {
        
        Route::get('/{depart}/make-po', [PurchaseOrderController::class, 'index'])
        ->name('showMakePurchaseOrder');
        
        Route::post('/purchase-orders/store', [PurchaseOrderController::class, 'store'])
        ->name('purchase-orders.store');

        Route::get('/approve-po', [PurchaseOrderController::class, 'approveList'])
            ->name('showApprovePurchaseOrder');


    });
    
    Route::middleware('department:warehouse')->group(function () {
        
        Route::get('/{depart}/make-gp', [WarehouseController::class, 'index'])
        ->name('showMakeGoodReceipts');
        
        Route::post('/warehouse/goods-receipt/store', [WarehouseController::class, 'insertGoodReceipt']) ->name('insertGoodReceipt');
        
        
    });
    
    Route::middleware('department:finance')->group(function () {
        
        Route::get('/make-invoice/{noorder}', [InvoiceController::class, 'index'])->name(name: 'showMakeInvoice');

        Route::post('/accounting/invoice/store', [InvoiceController::class, 'insertInvoice'])
        ->name('insertInvoice');
        

        
        
    });
    
    Route::get('/detail-po/{noPurchasingOrder}', [PurchaseOrderController::class, 'detailPurchasingOrder'])->name('detailPurchasingOrder');





});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
