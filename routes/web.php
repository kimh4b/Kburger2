<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MenuItemController;
use App\Models\MenuItem;
use App\Http\Controllers\Admin\SlideController;
use App\Models\Slide;

Route::get('/', function () {
    $menuItems = MenuItem::all();
    $slides = Slide::all();
    return view('home', compact('menuItems', 'slides'));
});

Route::get('/menu', function () {
    $menuItems = MenuItem::all();
    return view('menu', compact('menuItems'));
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/book', function () {
    return view('book');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menu', MenuItemController::class)->parameters([
        'menu' => 'menuItem'
    ]);
    Route::resource('slides', SlideController::class);
});
