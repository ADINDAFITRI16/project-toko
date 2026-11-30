
<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/tentang', AboutController::class)->name('about');

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

require __DIR__.'/settings.php';
