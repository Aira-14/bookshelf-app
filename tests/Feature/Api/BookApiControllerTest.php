<?php

namespace Tests\Feature\Api\V1;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * GET /api/v1/books : データが0件の場合に空のコレクションと適切なペジネーションを返す
     */
    public function test_index_returns_empty_response_when_no_books_exist(): void
    {
        $response = $this->getJson('/api/v1/books');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'from', 'last_page', 'path', 'per_page', 'to', 'total'],
            ])
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.total', 0);
    }

    /**
     * GET /api/v1/books : 一覧表示、JSONレスポンス構造、検索・フィルタリングの検証
     */
    public function test_index_returns_books_list_with_correct_structure_and_filters(): void
    {
        $user = User::factory()->create();
        $genreA = Genre::factory()->create(['name' => 'プログラミング']);
        $genreB = Genre::factory()->create(['name' => '小説']);

        $book1 = Book::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laravel実践ガイド',
            'author' => '山田太郎',
        ]);
        $book1->genres()->attach($genreA->id);

        $book2 = Book::factory()->create([
            'user_id' => $user->id,
            'title' => '夏目漱石全集',
            'author' => '夏目漱石',
        ]);
        $book2->genres()->attach($genreB->id);

        // 1. 全件取得（BookListResource の正確なキー構造と順序の確認）
        $response = $this->getJson('/api/v1/books');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'author',
                        'image_url',
                        'genres' => [
                            '*' => ['id', 'name'],
                        ],
                        'reviews_avg_rating',
                        'reviews_count',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ])
            ->assertJsonCount(2, 'data');

        // 2. キーワード検索（タイトル / 著者名）
        $keywordResponse = $this->getJson('/api/v1/books?keyword=Laravel');
        $keywordResponse->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $book1->id);

        // 3. ジャンル絞り込み
        $genreResponse = $this->getJson("/api/v1/books?genre_id={$genreB->id}");
        $genreResponse->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $book2->id);
    }

    /**
     * GET /api/v1/books/{book} : 詳細表示とJSON構造・内容の検証
     */
    public function test_show_returns_book_detail_with_correct_structure_and_data(): void
    {
        $user = User::factory()->create(['name' => 'レビュアー']);
        $genre = Genre::factory()->create(['name' => '技術書']);
        $book = Book::factory()->create([
            'user_id' => $user->id,
            'title' => 'テスト駆動開発入門',
            'author' => 'テスト花子',
            'isbn' => '9784123456789',
            'description' => 'TDDの詳細解説書です。',
        ]);
        $book->genres()->attach($genre->id);

        Review::factory()->create([
            'book_id' => $book->id,
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => '最高の書籍です。',
        ]);

        $response = $this->getJson("/api/v1/books/{$book->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'author',
                    'isbn',
                    'published_date',
                    'description',
                    'image_url',
                    'genres' => [
                        '*' => ['id', 'name'],
                    ],
                    'reviews_avg_rating',
                    'reviews_count',
                    'reviews' => [
                        '*' => [
                            'id',
                            'user_name',
                            'rating',
                            'comment',
                            'created_at',
                        ],
                    ],
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJsonPath('data.id', $book->id)
            ->assertJsonPath('data.title', 'テスト駆動開発入門')
            ->assertJsonPath('data.isbn', '9784123456789')
            ->assertJsonPath('data.genres.0.id', $genre->id)
            ->assertJsonPath('data.reviews_avg_rating', 5)
            ->assertJsonPath('data.reviews_count', 1)
            ->assertJsonPath('data.reviews.0.rating', 5)
            ->assertJsonPath('data.reviews.0.user_name', 'レビュアー');
    }

    /**
     * GET /api/v1/books/{book} : 存在しないリソース指定時に 404 を返す
     */
    public function test_show_returns_404_for_non_existent_book(): void
    {
        $response = $this->getJson('/api/v1/books/99999');

        $response->assertNotFound();
    }

    /**
     * POST /api/v1/books : 書籍新規登録（201 Created）
     */
    public function test_store_creates_new_book_and_returns_201(): void
    {
        $user = User::factory()->create();
        $genres = Genre::factory()->count(2)->create();

        $payload = [
            'user_id' => $user->id,
            'title' => 'API新規書籍',
            'author' => 'API著者',
            'isbn' => '9784987654321',
            'published_date' => '2026-01-01',
            'description' => 'API経由で作成された本です。',
            'genres' => $genres->pluck('id')->toArray(),
            'image_url' => 'https://example.com/api-image.jpg',
        ];

        $response = $this->postJson('/api/v1/books', $payload);

        $response->assertCreated()
            ->assertJsonPath('message', '書籍を登録しました。')
            ->assertJsonPath('data.title', 'API新規書籍')
            ->assertJsonPath('data.isbn', '9784987654321')
            ->assertJsonPath('data.reviews_avg_rating', 0)
            ->assertJsonPath('data.reviews_count', 0);

        $this->assertDatabaseHas('books', [
            'isbn' => '9784987654321',
            'title' => 'API新規書籍',
        ]);

        foreach ($genres as $genre) {
            $this->assertDatabaseHas('book_genre', [
                'genre_id' => $genre->id,
            ]);
        }
    }

    /**
     * PUT /api/v1/books/{book} : 書籍情報更新（200 OK）
     */
    public function test_update_modifies_existing_book(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $user->id,
            'title' => '更新前タイトル',
        ]);
        $newGenres = Genre::factory()->count(2)->create();

        $payload = [
            'user_id' => $user->id,
            'title' => '更新後タイトル',
            'author' => $book->author,
            'isbn' => $book->isbn,
            'published_date' => $book->published_date,
            'description' => '説明を更新しました。',
            'genres' => $newGenres->pluck('id')->toArray(),
            'image_url' => $book->image_url,
        ];

        $response = $this->putJson("/api/v1/books/{$book->id}", $payload);

        $response->assertOk()
            ->assertJsonPath('message', '書籍情報を更新しました。')
            ->assertJsonPath('data.id', $book->id)
            ->assertJsonPath('data.title', '更新後タイトル');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '更新後タイトル',
        ]);
    }

    /**
     * PUT /api/v1/books/{book} : 存在しない書籍の更新で 404 を返す
     */
    public function test_update_returns_404_for_non_existent_book(): void
    {
        $user = User::factory()->create();

        $payload = [
            'user_id' => $user->id,
            'title' => 'テスト',
            'author' => 'テスト',
            'isbn' => '9784123456789',
            'published_date' => '2026-01-01',
            'genres' => [1],
        ];

        $response = $this->putJson('/api/v1/books/99999', $payload);

        $response->assertNotFound();
    }

    /**
     * DELETE /api/v1/books/{book} : 書籍削除（200 OK）
     */
    public function test_destroy_deletes_book_and_returns_200(): void
    {
        $book = Book::factory()->create();
        Review::factory()->create(['book_id' => $book->id]);

        $response = $this->deleteJson("/api/v1/books/{$book->id}");

        $response->assertOk()
            ->assertJsonPath('message', '書籍を削除しました。');

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);

        $this->assertDatabaseMissing('reviews', [
            'book_id' => $book->id,
        ]);
    }

    /**
     * DELETE /api/v1/books/{book} : 存在しない書籍の削除で 404 を返す
     */
    public function test_destroy_returns_404_for_non_existent_book(): void
    {
        $response = $this->deleteJson('/api/v1/books/99999');

        $response->assertNotFound();
    }
}
