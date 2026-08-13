<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnauthenticatedRedirectTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未認証ユーザーが保護されたルートにアクセスした際、ログイン画面へリダイレクトされる
     *
     * @dataProvider protectedRoutesProvider
     */
    public function test_unauthenticated_user_is_redirected_to_login(string $method, string $routeName, array $routeParams = []): void
    {
        // ルートパラメータに必要なダミーモデルが存在しない場合のエラーを防ぐため仮作成
        $book = Book::factory()->create();
        $review = Review::factory()->create(['book_id' => $book->id]);
        $genre = Genre::factory()->create();

        // 動的なパラメータ置換
        $params = array_map(function ($value) use ($book, $review, $genre) {
            return match ($value) {
                '{book}' => $book->id,
                '{review}' => $review->id,
                '{genre}' => $genre->id,
                default => $value,
            };
        }, $routeParams);

        $response = $this->call($method, route($routeName, $params));

        // 未認証時は /login へリダイレクト（302）
        $response->assertRedirect('/login');
    }

    /**
     * 保護されている全ルートのデータプロバイダ
     */
    public static function protectedRoutesProvider(): array
    {
        return [
            // 書籍登録・編集・削除
            'books.create' => ['GET', 'books.create'],
            'books.store' => ['POST', 'books.store'],
            'books.edit' => ['GET', 'books.edit', ['{book}']],
            'books.update' => ['PUT', 'books.update', ['{book}']],
            'books.destroy' => ['DELETE', 'books.destroy', ['{book}']],

            // レビュー投稿・編集・更新・削除・いいね
            'reviews.store' => ['POST', 'reviews.store', ['{book}']],
            'reviews.edit' => ['GET', 'reviews.edit', ['{review}']],
            'reviews.update' => ['PUT', 'reviews.update', ['{review}']],
            'reviews.destroy' => ['DELETE', 'reviews.destroy', ['{review}']],
            'reviews.like' => ['POST', 'reviews.like', ['{review}']],

            // お気に入り機能
            'favorites.index' => ['GET', 'favorites.index'],
            'favorites.toggle' => ['POST', 'favorites.toggle', ['{book}']],

            // ジャンル CRUD
            'genres.index' => ['GET', 'genres.index'],
            'genres.create' => ['GET', 'genres.create'],
            'genres.store' => ['POST', 'genres.store'],
            'genres.show' => ['GET', 'genres.show', ['{genre}']],
            'genres.edit' => ['GET', 'genres.edit', ['{genre}']],
            'genres.update' => ['PUT', 'genres.update', ['{genre}']],
            'genres.destroy' => ['DELETE', 'genres.destroy', ['{genre}']],
        ];
    }

    /**
     * ゲストアクセスが許可されている公開ルートには、未認証でもアクセスできる
     */
    public function test_guest_can_access_public_routes(): void
    {
        $book = Book::factory()->create();

        // 1. 書籍一覧（/）
        $this->get(route('books.index'))->assertOk();

        // 2. ランキング（/ranking）
        $this->get(route('ranking.index'))->assertOk();

        // 3. 書籍詳細（/books/{book}）
        $this->get(route('books.show', $book))->assertOk();
    }
}
