<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return Inertia::render('helloworld');
});

Route::get('/table',function(){

    $num = range(1,20);

    return Inertia::render('table',['items'=>$num]);
});

Route::get('/createItem',function(){
    return Inertia::render('createform'); 
})->name('item.create');

Route::post('/store',[ItemController::class, 'store'])->name('item.store');

Route::get('/itemlist',[ItemController::class, 'index'])->name('item.index');


Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
