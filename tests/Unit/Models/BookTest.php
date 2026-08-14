<?php

namespace Tests\Unit\Models;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 【検証】Book -> User (多対1)
     * 書籍が特定の投稿者（ユーザー）に属しているリレーションの検証
     */
    public function test_book_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $book->user);
        $this->assertEquals($user->id, $book->user->id);
    }

    /**
     * 【検証】Book -> Review (1対多)
     * 1つの書籍に複数のレビューが紐付くリレーションの検証
     */
    public function test_book_has_many_reviews(): void
    {
        $book = Book::factory()->create();
        Review::factory()->count(2)->create(['book_id' => $book->id]);

        $this->assertCount(2, $book->reviews);
        $this->assertInstanceOf(Review::class, $book->reviews->first());
    }

    /**
     * 【検証】Book <-> Genre (多対多 / book_genre テーブル)
     * 1つの書籍に複数のジャンルが設定できるリレーションの検証
     */
    public function test_book_belongs_to_many_genres(): void
    {
        $book = Book::factory()->create();
        $genre = Genre::factory()->create();

        $book->genres()->attach($genre->id);

        $this->assertTrue($book->genres->contains($genre));
        $this->assertEquals($genre->id, $book->genres->first()->id);
    }

    /**
     * 【検証】Book <-> User (多対多 / favorites テーブル)
     * 1つの書籍が複数のユーザーから「お気に入り登録」されるリレーションの検証
     */
    public function test_book_belongs_to_many_favorited_by_users(): void
    {
        $book = Book::factory()->create();
        $user = User::factory()->create();

        $book->favoritedByUsers()->attach($user->id);

        $this->assertTrue($book->favoritedByUsers->contains($user));
        $this->assertEquals($user->id, $book->favoritedByUsers->first()->id);
    }
}
