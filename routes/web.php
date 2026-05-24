<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;

/*
|--------------------------------------------------------------------------
| FRONTEND WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'index']);

Route::get('/blog/{slug}', [FrontendController::class, 'show']);

Route::get('/search', [FrontendController::class, 'search']);


/*
|--------------------------------------------------------------------------
| ADMIN AUTH PAGE
|--------------------------------------------------------------------------
*/

Route::get('/admin', function () {

    if(auth()->check()) {
         return redirect('/admin/dashboard');
        //  return redirect('/admin.blog.index');
    }

    return view('admin.auth');

});


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {

        return view('admin.dashboard');

    });

    Route::resource('/blogs', BlogController::class);

    Route::resource('/categories', CategoryController::class);

    Route::resource('/tags', TagController::class);

});

require __DIR__.'/auth.php';