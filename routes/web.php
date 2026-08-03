<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RankingController;


// 書籍一覧（ゲスト可）
Route::get('/', [BookController::class, 'index'])->name('books.index');

// ランキング（ゲスト可）
Route::get('ranking', [RankingController::class, 'index'])->name('ranking.index');


// ログイン必須のルートグループ
Route::middleware('auth')->group(function () {

    // 書籍の登録・編集・削除
    Route::resource('books', BookController::class)->except(['index', 'show']);

    // レビューの投稿・編集・削除・いいね
    Route::post('books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');

    // お気に入り
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{book}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // ジャンルのCRUDルート
    Route::resource('genres', GenreController::class);
});

// 書籍詳細（ゲスト可）
Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
