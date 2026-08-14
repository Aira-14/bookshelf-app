<?php

namespace Tests\Unit\Models;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 【検証】Review -> User (多対1)
     * レビューが投稿者（ユーザー）に属しているリレーションの検証
     */
    public function test_review_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $review->user);
        $this->assertEquals($user->id, $review->user->id);
    }

    /**
     * 【検証】Review -> Book (多対1)
     * レビューが対象の書籍に属しているリレーションの検証
     */
    public function test_review_belongs_to_book(): void
    {
        $book = Book::factory()->create();
        $review = Review::factory()->create(['book_id' => $book->id]);

        $this->assertInstanceOf(Book::class, $review->book);
        $this->assertEquals($book->id, $review->book->id);
    }

    /**
     * 【検証】Review <-> User (多対多 / review_likes テーブル)
     * 1つのレビューに対して複数のユーザーが「いいね」できるリレーションの検証
     */
    public function test_review_belongs_to_many_liked_by_users(): void
    {
        $review = Review::factory()->create();
        $user = User::factory()->create();

        $review->likedByUsers()->attach($user->id);

        $this->assertTrue($review->likedByUsers->contains($user));
        $this->assertEquals($user->id, $review->likedByUsers->first()->id);
    }
}
