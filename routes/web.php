<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;


Route::get('/', function () {
    return redirect()->route('login');
});

// 仮ルート
Route::middleware('auth')->group(function () {
    // 1. 書籍一覧
    Route::get('/books', fn() => '書籍一覧（準備中）')->name('books.index');
    
    // 2. 書籍登録
    Route::get('/books/create', fn() => '書籍登録（準備中）')->name('books.create');
    
    // 3. 書籍詳細
    Route::get('/books/{book}', fn($book) => "書籍詳細：ID {$book}（準備中）")->name('books.show');

    // 4. ランキング
    Route::get('/ranking', fn() => 'ランキング（準備中）')->name('ranking.index');

    // 5. お気に入り
    Route::get('/favorites', fn() => 'お気に入り（準備中）')->name('favorites.index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('genres', GenreController::class);
});