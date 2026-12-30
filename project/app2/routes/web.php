<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FbPostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fb_post', [FbPostController::class, 'index'])->name('fb-post.index');
Route::post('/fb_post/tags', [FbPostController::class, 'saveTags'])->name('fb-post.tags');
Route::get('/fb_post_calender', [FbPostController::class, 'calendar'])->name('fb-post.calendar');
Route::get('/fb_post_search', [FbPostController::class, 'search'])->name('fb-post.search');
Route::post('/fb_post_search/tags', [FbPostController::class, 'bulkTags'])->name('fb-post.bulk-tags');
