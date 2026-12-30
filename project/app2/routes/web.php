<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FbPostController;
use App\Http\Controllers\AvPapaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fb_post', [FbPostController::class, 'index'])->name('fb-post.index');
Route::post('/fb_post/tags', [FbPostController::class, 'saveTags'])->name('fb-post.tags');
Route::get('/fb_post_calender', [FbPostController::class, 'calendar'])->name('fb-post.calendar');
Route::get('/av_papa', [AvPapaController::class, 'calendar'])->name('av-papa.calendar');
Route::post('/av_papa', [AvPapaController::class, 'store'])->name('av-papa.store');
Route::put('/av_papa/{id}', [AvPapaController::class, 'update'])->whereNumber('id')->name('av-papa.update');
Route::delete('/av_papa/{id}', [AvPapaController::class, 'destroy'])->whereNumber('id')->name('av-papa.destroy');
Route::post('/av_papa/tags', [AvPapaController::class, 'saveTags'])->name('av-papa.tags');
Route::post('/av_papa/bulk-tags', [AvPapaController::class, 'bulkTags'])->name('av-papa.bulk-tags');
Route::get('/fb_post_search', [FbPostController::class, 'search'])->name('fb-post.search');
Route::post('/fb_post_search/tags', [FbPostController::class, 'bulkTags'])->name('fb-post.bulk-tags');
