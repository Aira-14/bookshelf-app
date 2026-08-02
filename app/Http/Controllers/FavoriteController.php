<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FavoriteController extends Controller
{
    use AuthorizesRequests;

    /**
     * お気に入り一覧表示
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $books = $user->favoriteBooks()
            ->latest('book_user.created_at')
            ->paginate(10);

        return view('favorites.index', compact('books'));
    }

    /**
     * 書籍のお気に入り切り替え
     */
    public function toggle(Book $book): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $user->favoriteBooks()->toggle($book->id);

        return back();
    }
}
