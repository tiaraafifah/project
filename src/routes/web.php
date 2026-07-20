<?php

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::with(['category', 'variants'])
        ->where('is_active', true)
        ->latest()
        ->take(6)
        ->get();

    return view('store.home', compact('products'));
})->name('store.home');

Route::get('/catalog', function () {
    $products = Product::with(['category', 'variants'])
        ->where('is_active', true)
        ->latest()
        ->get();

    return view('store.catalog', compact('products'));
})->name('store.catalog');

Route::get('/product/{product}', function (Product $product) {
    $product->load(['category', 'variants']);

    return view('store.product-detail', compact('product'));
})->name('store.product.detail');

Route::get('/checkout', function () {
    return view('store.checkout');
})->name('store.checkout');
