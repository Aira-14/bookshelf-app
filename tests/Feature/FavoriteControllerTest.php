<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteControllerTest extends TestCase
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
     * お気に入り一覧画面を表示できる
     */
    public function test_index_displays_favorite_books_list(): void
    {
        $books = Book::factory()->count(3)->create();

        $this->user->favoriteBooks()->attach($books->pluck('id'));

        $response = $this->get(route('favorites.index'));

        $response->assertOk();
        $response->assertViewIs('favorites.index');
        $response->assertViewHas('books');
    }

    /**
     * 書籍のお気に入りを切り替え（追加・解除）できる
     */
    public function test_toggle_adds_and_removes_favorite_book(): void
    {
        $book = Book::factory()->create();

        // 1回目：お気に入り追加
        $response1 = $this->from(route('books.show', $book))
            ->post(route('favorites.toggle', $book));

        $response1->assertRedirect(route('books.show', $book));

        $this->assertDatabaseHas('book_user', [
            'user_id' => $this->user->id,
            'book_id' => $book->id,
        ]);

        // 2回目：お気に入り解除（toggle動作）
        $response2 = $this->from(route('books.show', $book))
            ->post(route('favorites.toggle', $book));

        $response2->assertRedirect(route('books.show', $book));

        $this->assertDatabaseMissing('book_user', [
            'user_id' => $this->user->id,
            'book_id' => $book->id,
        ]);
    }
}
