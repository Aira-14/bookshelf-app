<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewControllerTest extends TestCase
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
     * レビューを新規投稿できる
     */
    public function test_store_creates_new_review(): void
    {
        $book = Book::factory()->create();

        $payload = [
            'rating' => 5,
            'comment' => 'とても素晴らしい本でした！',
        ];

        $response = $this->post(route('reviews.store', $book), $payload);

        $response->assertRedirect(route('books.show', $book));
        $response->assertSessionHas('success', 'レビューを投稿しました。');

        $this->assertDatabaseHas('reviews', [
            'book_id' => $book->id,
            'user_id' => $this->user->id,
            'rating' => 5,
            'comment' => 'とても素晴らしい本でした！',
        ]);
    }

    /**
     * 投稿時：バリデーションエラー（評価やコメントが未入力・不正値）
     */
    public function test_store_fails_validation_when_input_is_invalid(): void
    {
        $book = Book::factory()->create();

        $response = $this->post(route('reviews.store', $book), []);

        $response->assertSessionHasErrors([
            'rating' => '評価は必須です',
            'comment' => 'コメントは必須です',
        ]);

        $responseOutRange = $this->post(route('reviews.store', $book), [
            'rating' => 6,
            'comment' => 'テストコメント',
        ]);

        $responseOutRange->assertSessionHasErrors(['rating']);
    }

    /**
     * 投稿時：コメントが1000文字を超えている場合はバリデーションエラー
     */
    public function test_store_fails_validation_when_comment_exceeds_max_length(): void
    {
        $book = Book::factory()->create();

        $payload = [
            'rating' => 5,
            'comment' => str_repeat('あ', 1001), // 1000文字超過
        ];

        $response = $this->post(route('reviews.store', $book), $payload);

        $response->assertSessionHasErrors([
            'comment' => 'コメントは1000文字以内で入力してください',
        ]);
    }

    /**
     * 自分が投稿したレビューの編集画面を表示できる
     */
    public function test_edit_displays_form_for_own_review(): void
    {
        $review = Review::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('reviews.edit', $review));

        $response->assertOk();
        $response->assertViewIs('reviews.edit');
        $response->assertViewHas('review');
    }

    /**
     * 他人が投稿したレビューの編集画面表示は認可エラー（403）
     */
    public function test_edit_forbidden_for_other_users_review(): void
    {
        $otherUser = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->get(route('reviews.edit', $review));

        $response->assertForbidden();
    }

    /**
     * 自分が投稿したレビューを更新できる
     */
    public function test_update_modifies_own_review(): void
    {
        $review = Review::factory()->create([
            'user_id' => $this->user->id,
            'rating' => 3,
            'comment' => '変更前のコメント',
        ]);

        $payload = [
            'rating' => 4,
            'comment' => '変更後のコメント',
        ];

        $response = $this->put(route('reviews.update', $review), $payload);

        $response->assertRedirect(route('books.show', $review->book_id));
        $response->assertSessionHas('success', 'レビューを更新しました。');

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'rating' => 4,
            'comment' => '変更後のコメント',
        ]);
    }

    /**
     * 他人が投稿したレビューの更新は認可エラー（403）
     */
    public function test_update_forbidden_for_other_users_review(): void
    {
        $otherUser = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $otherUser->id]);

        $payload = [
            'rating' => 5,
            'comment' => '不正な更新の試み',
        ];

        $response = $this->put(route('reviews.update', $review), $payload);

        $response->assertForbidden();
    }

    /**
     * 自分が投稿したレビューを削除できる
     */
    public function test_destroy_deletes_own_review(): void
    {
        $review = Review::factory()->create(['user_id' => $this->user->id]);

        $response = $this->delete(route('reviews.destroy', $review));

        $response->assertRedirect(route('books.show', $review->book_id));
        $response->assertSessionHas('success', 'レビューを削除しました。');

        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
    }

    /**
     * 他人が投稿したレビューの削除は認可エラー（403）
     */
    public function test_destroy_forbidden_for_other_users_review(): void
    {
        $otherUser = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->delete(route('reviews.destroy', $review));

        $response->assertForbidden();

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
        ]);
    }

    /**
     * レビューへのいいねを切り替え（追加・解除）できる
     */
    public function test_like_toggles_review_like_status(): void
    {
        $review = Review::factory()->create();

        // 1回目のリクエスト: いいね追加
        $response1 = $this->post(route('reviews.like', $review));
        $response1->assertRedirect(route('books.show', $review->book_id));

        $this->assertDatabaseHas('review_likes', [
            'user_id' => $this->user->id,
            'review_id' => $review->id,
        ]);

        // 2回目のリクエスト: いいね解除（toggle動作）
        $response2 = $this->post(route('reviews.like', $review));
        $response2->assertRedirect(route('books.show', $review->book_id));

        $this->assertDatabaseMissing('review_likes', [
            'user_id' => $this->user->id,
            'review_id' => $review->id,
        ]);
    }
}
