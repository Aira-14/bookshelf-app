<?php

namespace Tests\Unit\Models;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 【検証】User -> Book (1対多)
     * ユーザーが複数の書籍を投稿（所有）できるリレーションの検証
     */
    public function test_user_has_many_books(): void
    {
        $user = User::factory()->create();
        Book::factory()->count(2)->create(['user_id' => $user->id]);

        $this->assertCount(2, $user->books);
        $this->assertInstanceOf(Book::class, $user->books->first());
    }

    /**
     * 【検証】User -> Review (1対多)
     * ユーザーが複数のレビューを投稿できるリレーションの検証
     */
    public function test_user_has_many_reviews(): void
    {
        $user = User::factory()->create();
        Review::factory()->count(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->reviews);
        $this->assertInstanceOf(Review::class, $user->reviews->first());
    }

    /**
     * 【検証】User <-> Book (多対多 / favorites テーブル)
     * ユーザーが複数の書籍をお気に入り登録できるリレーションの検証
     */
    public function test_user_belongs_to_many_favorite_books(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $user->favoriteBooks()->attach($book->id);

        $this->assertTrue($user->favoriteBooks->contains($book));
        $this->assertEquals($book->id, $user->favoriteBooks->first()->id);
    }

    /**
     * 【検証】User <-> Review (多対多 / review_likes テーブル)
     * ユーザーが複数のレビューに「いいね」できるリレーションの検証
     */
    public function test_user_belongs_to_many_liked_reviews(): void
    {
        $user = User::factory()->create();
        $review = Review::factory()->create();

        $user->likedReviews()->attach($review->id);

        $this->assertTrue($user->likedReviews->contains($review));
        $this->assertEquals($review->id, $user->likedReviews->first()->id);
    }
}
