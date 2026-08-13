<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankingControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * ランキング一覧画面を表示できる
     */
    public function test_index_displays_ranking_page(): void
    {
        $book = Book::factory()->create();
        Review::factory()->create(['book_id' => $book->id, 'rating' => 5]);

        $response = $this->get(route('ranking.index'));

        $response->assertOk();
        $response->assertViewIs('ranking.index');
        $response->assertViewHas('rankedBooks');
    }

    /**
     * 平均評価が高い順、レビュー数が多い順にソートされ、レビューなしの書籍は除外される
     */
    public function test_index_orders_books_by_avg_rating_and_reviews_count(): void
    {
        // 1. レビューなしの書籍（ランキングに含まれないはず）
        $noReviewBook = Book::factory()->create();

        // 2. 平均評価 3.0 の書籍（星3が1件）
        $bookAvg3 = Book::factory()->create();
        Review::factory()->create(['book_id' => $bookAvg3->id, 'rating' => 3]);

        // 3. 平均評価 5.0（レビュー1件）の書籍
        $bookAvg5With1Review = Book::factory()->create();
        Review::factory()->create(['book_id' => $bookAvg5With1Review->id, 'rating' => 5]);

        // 4. 平均評価 5.0（レビュー2件）の書籍 -> 平均が同じならレビュー数が多いこちらが上になる
        $bookAvg5With2Reviews = Book::factory()->create();
        Review::factory()->create(['book_id' => $bookAvg5With2Reviews->id, 'rating' => 5]);
        Review::factory()->create(['book_id' => $bookAvg5With2Reviews->id, 'rating' => 5]);

        $response = $this->get(route('ranking.index'));

        $response->assertOk();

        /** @var Collection $rankedBooks */
        $rankedBooks = $response->viewData('rankedBooks');

        // レビューなしの書籍は除外されるため全3件
        $this->assertCount(3, $rankedBooks);

        // 順序の検証: 1位 (平均5 / 2件) -> 2位 (平均5 / 1件) -> 3位 (平均3 / 1件)
        $this->assertEquals($bookAvg5With2Reviews->id, $rankedBooks->get(0)->id);
        $this->assertEquals($bookAvg5With1Review->id, $rankedBooks->get(1)->id);
        $this->assertEquals($bookAvg3->id, $rankedBooks->get(2)->id);
    }

    /**
     * ランキングは最大10件まで取得される
     */
    public function test_index_limits_ranking_to_ten_books(): void
    {
        $books = Book::factory()->count(15)->create();

        foreach ($books as $book) {
            Review::factory()->create(['book_id' => $book->id, 'rating' => rand(1, 5)]);
        }

        $response = $this->get(route('ranking.index'));

        $response->assertOk();

        $rankedBooks = $response->viewData('rankedBooks');
        $this->assertCount(10, $rankedBooks);
    }
}
