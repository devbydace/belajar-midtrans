<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Pages\Products;
use App\Livewire\Pages\Checkout;
use App\Livewire\Pages\PaymentSuccess;
use App\Livewire\Pages\Transactions;

Route::get('/', Products::class)->name('home');
Route::get('/checkout/{book}', Checkout::class)->name('checkout');
Route::get('/payment-success', PaymentSuccess::class)->name('payment.success');
Route::get('/transactions', Transactions::class)->name('transactions.index');
Route::post('/webhook/midtrans', [App\Http\Controllers\MidtransWebhookController::class, 'handle'])->name('webhook.midtrans');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
