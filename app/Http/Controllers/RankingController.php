<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class RankingController extends Controller
{
    /**
     * レビュー平均評価 TOP 10 のランキング一覧表示
     */
    public function index(): View
    {
        $rankedBooks = Book::query()
            // レビューが1件以上存在する書籍のみに絞り込む
            ->has('reviews')
            // 各書籍のレビュー件数を取得 ($book->reviews_count)
            ->withCount('reviews')
            // 各書籍のレビュー評価(rating)の平均値を取得 ($book->reviews_avg_rating)
            ->withAvg('reviews', 'rating')
            // 平均評価が高い順に並び替え
            ->orderByDesc('reviews_avg_rating')
            // 平均評価が同点の場合はレビュー件数が多い順、それも同じならID順
            ->orderByDesc('reviews_count')
            ->orderBy('id')
            // 上位10件のみ取得
            ->take(10)
            ->get();

        return view('ranking.index', compact('rankedBooks'));
    }
}
