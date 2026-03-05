<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard/posts', [\App\Http\Controllers\PostController::class, 'index'])->name('posts.index');

Route::get('/dashboard/posts/create', [App\Http\Controllers\PostController::class, 'create'])->name('posts.create');

Route::post('/dashboard/posts/', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');

Route::delete('/dashboard/posts/delete/{id}', [App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');

Route::get('/dashboard/posts/{id}/edit/', [App\Http\Controllers\PostController::class, 'edit'])->name('posts.edit');

Route::post('/dashboard/posts/{id}', [App\Http\Controllers\PostController::class, 'update'])->name('posts.update');

Route::get('/blogs/{id}/view', [App\Http\Controllers\PostController::class, 'show'])->name('posts.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/contact', function () {
    return view('contact');
});

use App\Http\Controllers\PostController;

Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');

Route::get('/blogs', [\App\Http\Controllers\PostController::class, 'blogs'])->name('blogs');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\ContactController;

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard/contact-entries', [ContactController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard.contacts');


require __DIR__.'/auth.php';
