<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 登録者（山田太郎）を取得
        $user = User::first();

        if (! $user) {
            return;
        }

        $genres = Genre::all()->pluck('id', 'name');

        $books = [
            [
                'title' => '吾輩は猫である',
                'author' => '夏目漱石',
                'isbn' => '9784101010014',
                'published_date' => '1905-01-01',
                'description' => '夏目漱石の長編小説であり、デビュー作。猫の視点から人間模様を描いた不朽の名作。',
                'image_number' => 1,
                'genres' => ['小説'],
            ],
            [
                'title' => '人を動かす',
                'author' => 'D・カーネギー',
                'isbn' => '9784422100524',
                'published_date' => '1936-10-01',
                'description' => '人対人関係の原則を分かりやすく説き明かした世界的なベストセラー。',
                'image_number' => 2,
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'title' => 'リーダブルコード',
                'author' => 'Dustin Boswell',
                'isbn' => '9784873115658',
                'published_date' => '2012-06-23',
                'description' => 'より良いコードを書くためのシンプルで実践的なテクニックが満載の名著。',
                'image_number' => 3,
                'genres' => ['技術書'],
            ],
            [
                'title' => '7つの習慣',
                'author' => 'スティーブン・R・コヴィー',
                'isbn' => '9784863940246',
                'published_date' => '2013-08-30',
                'description' => '真の成功と幸福を手にするための普遍的な原則をまとめた人格主義の教科書。',
                'image_number' => 4,
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'title' => '坊っちゃん',
                'author' => '夏目漱石',
                'isbn' => '9784101010021',
                'published_date' => '1906-04-01',
                'description' => '松山の中学校に赴任した正義感あふれる江戸っ子教師の暴れっぷりを描いた痛快小説。',
                'image_number' => 5,
                'genres' => ['小説'],
            ],
            [
                'title' => 'サピエンス全史',
                'author' => 'ユヴァル・ノア・ハラリ',
                'isbn' => '9784309226712',
                'published_date' => '2016-09-08',
                'description' => 'ホモ・サピエンスがどのようにして地球の支配者となったのかを多角的に解き明かす歴史書。',
                'image_number' => 6,
                'genres' => ['歴史', '科学'],
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9784048930598',
                'published_date' => '2017-12-18',
                'description' => 'アジイルソフトウェア開発の達人が教えるプログラミング作法とリファクタリングの実践。',
                'image_number' => 7,
                'genres' => ['技術書'],
            ],
            [
                'title' => '嫌われる勇気',
                'author' => '岸見一郎・古賀史健',
                'isbn' => '9784478025819',
                'published_date' => '2013-12-13',
                'description' => 'アルフレッド・アドラーの心理学を対話形式で分かりやすく解説したベストセラー。',
                'image_number' => 8,
                'genres' => ['自己啓発'],
            ],
            [
                'title' => '火花',
                'author' => '又吉直樹',
                'isbn' => '9784163902302',
                'published_date' => '2015-03-11',
                'description' => '売れないお笑い芸人の若者たちのお笑いへの情熱と葛藤を描いた芥川賞受賞作。',
                'image_number' => 9,
                'genres' => ['小説'],
            ],
            [
                'title' => 'FACTFULNESS',
                'author' => 'ハンス・ロスリング',
                'isbn' => '9784822289607',
                'published_date' => '2019-01-11',
                'description' => 'データに基づき世界を正しく見るための10のと思い込みを解き明かす一冊。',
                'image_number' => 10,
                'genres' => ['ビジネス', '科学'],
            ],
            [
                'title' => 'コンテナ物語',
                'author' => 'マルク・レビンソン',
                'isbn' => '9784822251468',
                'published_date' => '2007-01-18',
                'description' => '標準化された鉄の箱「コンテナ」が世界経済と物流を一変させた劇的な歴史を描く。',
                'image_number' => 11,
                'genres' => ['ビジネス', '歴史'],
            ],
        ];

        foreach ($books as $bookData) {
            $book = Book::firstOrCreate(
                ['isbn' => $bookData['isbn']],
                [
                    'user_id' => $user->id,
                    'title' => $bookData['title'],
                    'author' => $bookData['author'],
                    'published_date' => $bookData['published_date'],
                    'description' => $bookData['description'],
                    'image_url' => "https://placehold.co/200x300/e2e8f0/475569?text={$bookData['image_number']}",
                ]
            );

            $genreIds = collect($bookData['genres'])
                ->map(fn ($genreName) => $genres->get($genreName))
                ->filter()
                ->toArray();

            $book->genres()->sync($genreIds);
        }
    }
}
