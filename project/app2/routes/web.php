<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FbPostController;
use App\Http\Controllers\AvPapaController;
use App\Http\Controllers\HahahaSetController;
use App\Http\Controllers\MenuBaseController;
use App\Http\Controllers\AnimalTextController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/backgound/background_splashed_ink', [AnimalTextController::class, 'index']);
Route::post('/backgound/background_splashed_ink/settings', [AnimalTextController::class, 'save'])->name('animal-text.save');
Route::get('/backgound/background_splashed_text', [AnimalTextController::class, 'textIndex']);
Route::post('/backgound/background_splashed_text/settings', [AnimalTextController::class, 'saveText'])->name('animal-text.effects.save');

Route::get('/memu/base', [MenuBaseController::class, 'index'])->name('memu.base');
Route::get('/memu/base/setting', [MenuBaseController::class, 'setting'])->name('memu.setting');
Route::post('/memu/base/setting', [MenuBaseController::class, 'save'])->name('memu.save');

Route::get('/collection-background/{theme}', function (string $theme) {
    abort_unless(in_array($theme, ['social', 'video', 'jokes', 'social-stick', 'video-stick', 'jokes-stick', 'social-simple', 'video-simple', 'jokes-simple'], true), 404);
    return response()->file(resource_path('images/collection-backgrounds/'.$theme.'.png'), [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('collection.background');

Route::get('/hahaha_set', [HahahaSetController::class, 'index'])->name('hahaha-set.index');
Route::post('/hahaha_set', [HahahaSetController::class, 'store'])->name('hahaha-set.store');
Route::get('/hahaha_set/play', [HahahaSetController::class, 'play'])->name('hahaha-set.play');
Route::get('/hahaha_set/{id}', [HahahaSetController::class, 'show'])->name('hahaha-set.show');
Route::put('/hahaha_set/{id}', [HahahaSetController::class, 'update'])->name('hahaha-set.update');
Route::delete('/hahaha_set/{id}', [HahahaSetController::class, 'destroy'])->name('hahaha-set.destroy');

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
