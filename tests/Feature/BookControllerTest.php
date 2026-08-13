<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // ログイン用ユーザーの作成
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * 書籍一覧画面を表示できる
     */
    public function test_index_displays_books_list(): void
    {
        Book::factory()->count(3)->create();

        $response = $this->get(route('books.index'));

        $response->assertOk();
        $response->assertViewIs('books.index');
        $response->assertViewHas('books');
    }

    /**
     * 書籍登録画面を表示できる
     */
    public function test_create_displays_create_form(): void
    {
        Genre::factory()->count(2)->create();

        $response = $this->get(route('books.create'));

        $response->assertOk();
        $response->assertViewIs('books.create');
        $response->assertViewHas('genres');
    }

    /**
     * 書籍を新規登録できる
     */
    public function test_store_creates_new_book_with_genres(): void
    {
        $genres = Genre::factory()->count(2)->create();

        $payload = [
            'title' => 'テスト駆動開発入門',
            'author' => 'テスト太郎',
            'isbn' => '9784123456789',
            'published_date' => '2026-01-01',
            'description' => 'TDDの基本概念を学ぶ本です。',
            'genres' => $genres->pluck('id')->toArray(),
            'image_url' => 'https://example.com/image.jpg',
        ];

        $response = $this->post(route('books.store'), $payload);

        $book = Book::where('isbn', '9784123456789')->first();

        $response->assertRedirect(route('books.show', $book));
        $response->assertSessionHas('success', '書籍を登録しました。');

        // データベースに登録されているか確認
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'user_id' => $this->user->id,
            'title' => 'テスト駆動開発入門',
        ]);

        // 中間テーブルにジャンルが紐づいているか確認
        foreach ($genres as $genre) {
            $this->assertDatabaseHas('book_genre', [
                'book_id' => $book->id,
                'genre_id' => $genre->id,
            ]);
        }
    }

    /**
     * 登録時：必須項目が欠けている場合はバリデーションエラー
     */
    public function test_store_fails_validation_when_required_fields_are_missing(): void
    {
        $response = $this->post(route('books.store'), []);

        $response->assertSessionHasErrors([
            'title' => 'タイトルは必須です。',
            'author' => '著者は必須です。',
            'isbn' => 'ISBNは必須です。',
            'published_date' => '出版日は必須です。',
            'genres' => 'ジャンルは1つ以上選択してください。',
        ]);
    }

    /**
     * 登録時：文字列長オーバー、日付フォーマット違反、ジャンル不在、URL不正等のバリデーションエラー
     */
    public function test_store_fails_validation_for_invalid_formats_and_boundaries(): void
    {
        $payload = [
            'title' => str_repeat('a', 256),
            'author' => str_repeat('b', 256),
            'isbn' => '9784123456789',
            'published_date' => 'invalid-date-string',
            'genres' => [99999],
            'image_url' => 'not-a-valid-url',
        ];

        $response = $this->post(route('books.store'), $payload);

        $response->assertSessionHasErrors([
            'title' => 'タイトルは255文字以内で入力してください。',
            'author' => '著者名は255文字以内で入力してください。',
            'published_date' => '出版日は有効な日付形式で入力してください。',
            'genres.0',
            'image_url' => '画像URLは有効なURL形式で入力してください。',
        ]);
    }

    /**
     * 登録時：ジャンルが空配列（0件選択）の場合はバリデーションエラー
     */
    public function test_store_fails_validation_when_genres_array_is_empty(): void
    {
        $payload = [
            'title' => 'テスト本',
            'author' => 'テスト著者',
            'isbn' => '9784123456789',
            'published_date' => '2026-01-01',
            'genres' => [],
        ];

        $response = $this->post(route('books.store'), $payload);

        $response->assertSessionHasErrors([
            'genres' => 'ジャンルは1つ以上選択してください。',
        ]);
    }

    /**
     * 登録時：ISBN桁数不備や重複でバリデーションエラー
     */
    public function test_store_fails_when_isbn_is_invalid_or_not_unique(): void
    {
        Book::factory()->create(['isbn' => '9784123456789']);

        $response = $this->post(route('books.store'), ['isbn' => '978412345678']);
        $response->assertSessionHasErrors(['isbn' => 'ISBNは13桁で入力してください。']);

        $response = $this->post(route('books.store'), ['isbn' => '9784123456789']);
        $response->assertSessionHasErrors(['isbn' => 'そのISBNは既に使用されています。']);
    }

    /**
     * 登録時：画像URLが255文字を超えている場合はバリデーションエラー
     */
    public function test_store_fails_validation_when_image_url_exceeds_max_length(): void
    {
        $longUrl = 'https://example.com/'.str_repeat('a', 250);
        $payload = [
            'title' => 'テスト本',
            'author' => 'テスト著者',
            'isbn' => '9784123456789',
            'published_date' => '2026-01-01',
            'genres' => [Genre::factory()->create()->id],
            'image_url' => $longUrl,
        ];

        $response = $this->post(route('books.store'), $payload);

        $response->assertSessionHasErrors([
            'image_url' => '画像URLは255文字以内で入力してください。',
        ]);
    }

    /**
     * 書籍詳細画面を表示できる
     */
    public function test_show_displays_book_details(): void
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.show', $book));

        $response->assertOk();
        $response->assertViewIs('books.show');
        $response->assertViewHas('book');
    }

    /**
     * 自身が作成した書籍の編集画面を表示できる
     */
    public function test_edit_displays_form_for_own_book(): void
    {
        $book = Book::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('books.edit', $book));

        $response->assertOk();
        $response->assertViewIs('books.edit');
        $response->assertViewHasAll(['book', 'genres']);
    }

    /**
     * 他人が作成した書籍の編集画面表示は認可エラー（403）
     */
    public function test_edit_forbidden_for_other_users_book(): void
    {
        $otherUser = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->get(route('books.edit', $book));

        $response->assertForbidden();
    }

    /**
     * 自身が作成した書籍を更新できる
     */
    public function test_update_modifies_own_book_and_syncs_genres(): void
    {
        $book = Book::factory()->create([
            'user_id' => $this->user->id,
            'title' => '変更前のタイトル',
        ]);

        $newGenres = Genre::factory()->count(2)->create();

        $payload = [
            'title' => '変更後のタイトル',
            'author' => $book->author,
            'isbn' => $book->isbn,
            'published_date' => $book->published_date,
            'description' => $book->description ?? '説明文',
            'genres' => $newGenres->pluck('id')->toArray(),
            'image_url' => $book->image_url,
        ];

        $response = $this->put(route('books.update', $book), $payload);

        $response->assertRedirect(route('books.show', $book));
        $response->assertSessionHas('success', '書籍情報を更新しました。');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '変更後のタイトル',
        ]);
    }

    /**
     * 他人が作成した書籍の更新は認可エラー（403）
     */
    public function test_update_forbidden_for_other_users_book(): void
    {
        $otherUser = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $otherUser->id]);
        $genre = Genre::factory()->create();

        $payload = [
            'title' => '不正な更新',
            'author' => $book->author,
            'isbn' => $book->isbn,
            'published_date' => $book->published_date,
            'description' => $book->description,
            'genres' => [$genre->id],
            'image_url' => $book->image_url,
        ];

        $response = $this->put(route('books.update', $book), $payload);

        $response->assertForbidden();
    }

    /**
     * 自身が作成した書籍を削除できる
     */
    public function test_destroy_deletes_own_book(): void
    {
        $book = Book::factory()->create(['user_id' => $this->user->id]);

        $response = $this->delete(route('books.destroy', $book));

        $response->assertRedirect(route('books.index'));
        $response->assertSessionHas('success', '書籍を削除しました。');

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }

    /**
     * 他人が作成した書籍の削除は認可エラー（403）
     */
    public function test_destroy_forbidden_for_other_users_book(): void
    {
        $otherUser = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->delete(route('books.destroy', $book));

        $response->assertForbidden();

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }
}
