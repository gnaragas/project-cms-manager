<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



use App\Models\Page;

Route::get('/pages/{page}', function (Page $page) {
    return view('pages.show', compact('page'));
})->name('pages.show');


// admyv can view
Route::get('/{page:slug}', function (Page $page) {
    abort_unless(
        $page->status === 'published' || auth()->check(),
        404
    );

    return view('pages.show', compact('page'));
});


/*
use App\Models\Page;

Route::get('/pages/{page}/preview', function (Page $page) {
    return view('pages.preview', compact('page'));
})->name('pages.preview');
*.=/


Route::get('/pages/{page}/preview', function (Page $page) {
    return view('filament.pages.preview', compact('page'));
})->name('pages.preview');


/*
|--------------------------------------------------------------------------
| Web Routes
|

--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\Client\PageController;

Route::get('/pages/{page}', [PageController::class, 'show'])->name('pages.show');


use App\Filament\Resources\LayoutResource;

Route::get('/layouts/{page}', [LayoutResource::class, 'show'])->name('pages.show');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

