<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // テスト用のユーザーを作成し、認証状態にする
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * ジャンル一覧画面を表示できる
     */
    public function test_index_displays_genres_list(): void
    {
        Genre::factory()->count(3)->create();

        $response = $this->get(route('genres.index'));

        $response->assertOk();
        $response->assertViewIs('genres.index');
        $response->assertViewHas('genres');
    }

    /**
     * ジャンル登録画面を表示できる
     */
    public function test_create_displays_create_form(): void
    {
        $response = $this->get(route('genres.create'));

        $response->assertOk();
        $response->assertViewIs('genres.create');
    }

    /**
     * ジャンルを新規登録できる
     */
    public function test_store_creates_new_genre(): void
    {
        $payload = [
            'name' => 'プログラミング',
        ];

        $response = $this->post(route('genres.store'), $payload);

        $response->assertRedirect(route('genres.index'));
        $response->assertSessionHas('success', 'ジャンルを作成しました。');

        $this->assertDatabaseHas('genres', [
            'name' => 'プログラミング',
        ]);
    }

    /**
     * 登録時：ジャンル名が未入力の場合はバリデーションエラー
     */
    public function test_store_fails_when_name_is_missing(): void
    {
        $response = $this->post(route('genres.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors(['name' => 'ジャンル名は必須です']);
    }

    /**
     * 登録時：ジャンル名が255文字を超えている場合はバリデーションエラー
     */
    public function test_store_fails_validation_when_genre_name_exceeds_max_length(): void
    {
        $longName = str_repeat('a', 256);

        $payload = [
            'name' => $longName,
        ];

        $response = $this->post(route('genres.store'), $payload);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * 登録時：ジャンル名が重複している場合はバリデーションエラー
     */
    public function test_store_fails_when_name_is_not_unique(): void
    {
        Genre::factory()->create(['name' => '既存ジャンル']);

        $response = $this->post(route('genres.store'), [
            'name' => '既存ジャンル',
        ]);

        $response->assertSessionHasErrors(['name' => 'そのジャンル名は既に使用されています']);
    }

    /**
     * ジャンル詳細画面を表示できる
     */
    public function test_show_displays_genre_and_its_books(): void
    {
        $genre = Genre::factory()->create();

        $response = $this->get(route('genres.show', $genre));

        $response->assertOk();
        $response->assertViewIs('genres.show');
        $response->assertViewHasAll(['genre', 'books']);
    }

    /**
     * ジャンル編集画面を表示できる
     */
    public function test_edit_displays_edit_form(): void
    {
        $genre = Genre::factory()->create();

        $response = $this->get(route('genres.edit', $genre));

        $response->assertOk();
        $response->assertViewIs('genres.edit');
        $response->assertViewHas('genre');
    }

    /**
     * ジャンルを更新できる
     */
    public function test_update_modifies_genre(): void
    {
        $genre = Genre::factory()->create(['name' => '変更前']);

        $payload = [
            'name' => '変更後',
        ];

        $response = $this->put(route('genres.update', $genre), $payload);

        $response->assertRedirect(route('genres.index'));
        $response->assertSessionHas('success', 'ジャンルを更新しました。');

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
            'name' => '変更後',
        ]);
    }

    /**
     * 更新時：自身のジャンル名と同じ名称で更新した場合は成功する（uniqueルールの除外検証）
     */
    public function test_update_allows_same_name_for_same_genre(): void
    {
        $genre = Genre::factory()->create(['name' => '同じ名前']);

        $response = $this->put(route('genres.update', $genre), [
            'name' => '同じ名前',
        ]);

        $response->assertRedirect(route('genres.index'));
        $response->assertSessionHas('success', 'ジャンルを更新しました。');
    }

    /**
     * 更新時：他で既に使われているジャンル名への変更はバリデーションエラー
     */
    public function test_update_fails_when_name_conflicts_with_other_genre(): void
    {
        Genre::factory()->create(['name' => '他ジャンル']);
        $genre = Genre::factory()->create(['name' => '対象ジャンル']);

        $response = $this->put(route('genres.update', $genre), [
            'name' => '他ジャンル',
        ]);

        $response->assertSessionHasErrors(['name' => 'そのジャンル名は既に使用されています']);
    }

    /**
     * 書籍が紐づいていないジャンルは削除できる
     */
    public function test_destroy_deletes_genre_without_books(): void
    {
        $genre = Genre::factory()->create();

        $response = $this->delete(route('genres.destroy', $genre));

        $response->assertRedirect(route('genres.index'));
        $response->assertSessionHas('success', 'ジャンルを削除しました。');

        $this->assertDatabaseMissing('genres', [
            'id' => $genre->id,
        ]);
    }

    /**
     * 書籍が紐づいているジャンルは削除できない
     */
    public function test_destroy_prevents_deletion_if_books_exist(): void
    {
        $genre = Genre::factory()->create();
        $book = Book::factory()->create();

        $genre->books()->attach($book->id);

        $response = $this->delete(route('genres.destroy', $genre));

        $response->assertRedirect(route('genres.index'));
        $response->assertSessionHas('error', 'このジャンルには書籍が紐づいているため削除できません。');

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
        ]);
    }
}
