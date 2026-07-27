<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;


Route::get('/', function () {
    return redirect()->route('login');
});

// 書籍一覧（ゲスト可）
Route::get('books/index', [BookController::class, 'index'])->name('books.index');

// ログイン必須のルートグループ
Route::middleware('auth')->group(function () {

    // 書籍の登録・編集・削除
    Route::resource('books', BookController::class)->except(['index', 'show']);

    // レビューの投稿
    Route::post('books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    // レビュー編集画面の表示
    Route::get('reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    // レビューの編集
    Route::put('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    // レビューの削除
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    // レビューへのいいね
    Route::post('reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');

    // ランキング（仮）
    Route::get('ranking', fn() => 'ランキング（準備中）')->name('ranking.index');

    // お気に入り（仮）
    Route::get('favorites', fn() => 'お気に入り（準備中）')->name('favorites.index');

    Route::post('books/{book}/favorite', fn() => 'お気に入り（準備中）')->name('favorites.toggle');
    // Route::post('books/{book}/favorite', [App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // ジャンルのCRUDルート
    Route::resource('genres', GenreController::class);
});

// 書籍詳細（ゲスト可）
Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
