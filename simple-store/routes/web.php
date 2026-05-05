<?php

use Illuminate\Support\Facades\Auth;

// Admin routes - protected by both auth and admin middleware
Route::middleware('auth')->group(function(){
    //dashboard redirect based on role
Route::get('/dashboard',function(){
if(Auth::user()->role==='admin'){
    return redirect()->route('admin.dashboard');
}
    return redirect()->route('products.index');
})->name('dashboard');
// rest of your auth routes
});