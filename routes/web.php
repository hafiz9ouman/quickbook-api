<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuickBooksController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/quickbooks/connect', [QuickBooksController::class, 'connect'])->name('qb.connect');
Route::get('/quickbooks/callback', [QuickBooksController::class, 'callback'])->name('qb.callback');

Route::get('/', [QuickBooksController::class, 'index'])->name('home');

Route::get('/quickbooks/fetch', [QuickBooksController::class, 'fetch'])->middleware('qb.token')->name('qb.fetch');
Route::get('/quickbooks/export', [QuickBooksController::class, 'export'])->name('qb.export');

Route::get('/quickbooks/disconnect', function () {
    session()->flush();
    return redirect('/')->with('success', 'Disconnected from QuickBooks.');
})->name('qb.disconnect');