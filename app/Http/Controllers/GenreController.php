<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\GenreRequest;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GenreController extends Controller
{
    /**
     * ジャンル一覧表示
     */
    public function index(): View
    {
        $genres = Genre::withCount('books')
            ->orderBy('name', 'asc')
            ->get();

        return view('genres.index', compact('genres'));
    }

    /**
     * ジャンル登録画面表示
     */
    public function create(): View
    {
        return view('genres.create');
    }

    /**
     * ジャンル新規登録
     */
    public function store(GenreRequest $request): RedirectResponse
    {
        Genre::create($request->validated());

        return redirect()
            ->route('genres.index')
            ->with('success', 'ジャンルを作成しました。');
    }

    /**
     * ジャンル詳細表示
     */
    public function show(Genre $genre): \Illuminate\View\View
    {
        $books = $genre->books()
            ->with('genres')
            ->latest()
            ->paginate(10);

        return view('genres.show', compact('genre', 'books'));
    }

    /**
     * ジャンル編集画面表示
     */
    public function edit(Genre $genre): View
    {
        return view('genres.edit', compact('genre'));
    }

    /**
     * ジャンル更新
     */
    public function update(GenreRequest $request, Genre $genre): RedirectResponse
    {
        $genre->update($request->validated());

        return redirect()
            ->route('genres.index')
            ->with('success', 'ジャンルを更新しました。');
    }

    /**
     * ジャンル削除
     */
    public function destroy(\App\Models\Genre $genre)
    {
        if ($genre->books()->exists()) {
        return redirect()
            ->route('genres.index')
            ->with('error', 'このジャンルには書籍が紐づいているため削除できません。');
        }

        $genre->delete();

        return redirect()
            ->route('genres.index')
            ->with('success', 'ジャンルを削除しました。');
    }
}
