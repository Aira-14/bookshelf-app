<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $books = Book::all();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        $userMap = $users->keyBy('email');
        $bookMap = $books->keyBy('title');

        // 合計32件のレビュー定義（各書籍2〜4件配置）
        $reviewsData = [
            // 1. 吾輩は猫である (3件)
            [
                'book_title' => '吾輩は猫である',
                'user_email' => 'yamada@example.com',
                'rating' => 5,
                'comment' => '猫の人間観察の視点がとにかく鋭く、テンポの良い文章で引き込まれます。ユーモアの中に風刺が効いていて飽きません。',
            ],
            [
                'book_title' => '吾輩は猫である',
                'user_email' => 'suzuki@example.com',
                'rating' => 4,
                'comment' => '明治時代の言葉遣いなので最初は少し読みづらさを感じましたが、文脈に乗ると非常に面白く読めました。',
            ],
            [
                'book_title' => '吾輩は猫である',
                'user_email' => 'tanaka@example.com',
                'rating' => 4,
                'comment' => '古典の名作ですが今読んでも十分通用する面白さがあります。人間観察の教科書のような一冊。',
            ],

            // 2. 人を動かす (3件)
            [
                'book_title' => '人を動かす',
                'user_email' => 'sato@example.com',
                'rating' => 5,
                'comment' => '人間関係で悩んでいる全ての人におすすめしたいです。相手の立場に立つことの大切さを再認識しました。',
            ],
            [
                'book_title' => '人を動かす',
                'user_email' => 'takahashi@example.com',
                'rating' => 5,
                'comment' => 'ビジネスシーンだけでなく、家族や友人とのコミュニケーション全般に応用できる普遍的な原則ばかりです。',
            ],
            [
                'book_title' => '人を動かす',
                'user_email' => 'yamada@example.com',
                'rating' => 4,
                'comment' => 'エピソードが豊富で分かりやすい。定期的に読み返して身につけたいバイブルです。',
            ],

            // 3. リーダブルコード (3件)
            [
                'book_title' => 'リーダブルコード',
                'user_email' => 'suzuki@example.com',
                'rating' => 5,
                'comment' => 'エンジニア必読の書。変数名や関数の切り分け方など、明日からのコーディングですぐ使える実践的なノウハウが凝縮されています。',
            ],
            [
                'book_title' => 'リーダブルコード',
                'user_email' => 'tanaka@example.com',
                'rating' => 5,
                'comment' => 'チーム開発を行う上で共通言語となる一冊。新人研修のテキストとしても最適だと思います。',
            ],
            [
                'book_title' => 'リーダブルコード',
                'user_email' => 'sato@example.com',
                'rating' => 4,
                'comment' => '読みやすいコードとは何かを具体的に解説してくれています。定期的な復習に役立っています。',
            ],

            // 4. 7つの習慣 (3件)
            [
                'book_title' => '7つの習慣',
                'user_email' => 'takahashi@example.com',
                'rating' => 5,
                'comment' => '人生の指南書と言える素晴らしい一冊。主体的であることや優先順位の付け方など、生き方そのものを見直すきっかけになりました。',
            ],
            [
                'book_title' => '7つの習慣',
                'user_email' => 'yamada@example.com',
                'rating' => 4,
                'comment' => '分厚く読み応えがありますが、それだけの価値があります。インサイド・アウトの考え方に深く感銘を受けました。',
            ],
            [
                'book_title' => '7つの習慣',
                'user_email' => 'suzuki@example.com',
                'rating' => 3,
                'comment' => '内容は非常に素晴らしいのですが、翻訳がやや硬く読むのに少し根気が必要でした。',
            ],

            // 5. 坊っちゃん (3件)
            [
                'book_title' => '坊っちゃん',
                'user_email' => 'tanaka@example.com',
                'rating' => 4,
                'comment' => 'まっすぐで不器用な主人公のキャラクターが魅力的です。テンポよく展開する物語にあっという間に引き込まれました。',
            ],
            [
                'book_title' => '坊っちゃん',
                'user_email' => 'sato@example.com',
                'rating' => 5,
                'comment' => '正義感にあふれる坊っちゃんの暴れっぷりが爽快！登場人物たちのあだ名も個性的でクスッと笑えます。',
            ],
            [
                'book_title' => '坊っちゃん',
                'user_email' => 'takahashi@example.com',
                'rating' => 3,
                'comment' => '短編でサクッと読める夏目漱石の入門作。痛快なストーリーでスカッとしたい時におすすめです。',
            ],

            // 6. サピエンス全史 (3件)
            [
                'book_title' => 'サピエンス全史',
                'user_email' => 'yamada@example.com',
                'rating' => 5,
                'comment' => '認知革命、農業革命、科学革命という大きな枠組みで歴史を捉え直す視点が斬新で、世界観が一変するほどの衝撃を受けました。',
            ],
            [
                'book_title' => 'サピエンス全史',
                'user_email' => 'suzuki@example.com',
                'rating' => 5,
                'comment' => '「虚構を信じる能力」がホモ・サピエンスの強みであるという指摘に深く納得しました。圧倒的な面白さです。',
            ],
            [
                'book_title' => 'サピエンス全史',
                'user_email' => 'tanaka@example.com',
                'rating' => 4,
                'comment' => '膨大な知識とスケールの大きさに圧倒されます。人類の過去だけでなく未来についても深く考えさせられる名著。',
            ],

            // 7. Clean Code (3件)
            [
                'book_title' => 'Clean Code',
                'user_email' => 'sato@example.com',
                'rating' => 5,
                'comment' => 'コードの品質や保守性を高めるための姿勢が学べます。リファクタリングの意識が大きく変わりました。',
            ],
            [
                'book_title' => 'Clean Code',
                'user_email' => 'takahashi@example.com',
                'rating' => 4,
                'comment' => 'プロとしてのコードに対するこだわりを感じる一冊。ややJava寄りですが、本質的な設計思想は言語を問いません。',
            ],
            [
                'book_title' => 'Clean Code',
                'user_email' => 'yamada@example.com',
                'rating' => 4,
                'comment' => '関数の小ささや命名の重要性を痛感しました。コーダーからエンジニアへステップアップするために必須の書籍です。',
            ],

            // 8. 嫌われる勇気 (3件)
            [
                'book_title' => '嫌われる勇気',
                'user_email' => 'suzuki@example.com',
                'rating' => 5,
                'comment' => '「課題の分離」という考え方を知って、他人の評価に振り回されなくなり気が楽になりました。対話形式で非常に読みやすいです。',
            ],
            [
                'book_title' => '嫌われる勇気',
                'user_email' => 'tanaka@example.com',
                'rating' => 4,
                'comment' => '目的論の捉え方は最初ショックでしたが、自分の過去を言い訳にせず前を向くための強いメッセージを受け取りました。',
            ],
            [
                'book_title' => '嫌われる勇気',
                'user_email' => 'sato@example.com',
                'rating' => 5,
                'comment' => '人間関係の悩みを根本から捉え直すきっかけになる本。定期的に読み返して心を整えています。',
            ],

            // 9. 火花 (2件)
            [
                'book_title' => '火花',
                'user_email' => 'takahashi@example.com',
                'rating' => 4,
                'comment' => 'お笑い芸人の熱い葛藤や挫折がリアルに描かれています。ラストの展開と余韻が素晴らしかった。',
            ],
            [
                'book_title' => '火花',
                'user_email' => 'yamada@example.com',
                'rating' => 3,
                'comment' => '独特の情景描写と哲学的なセリフが印象的でした。好みが分かれるかもしれませんが、熱量が伝わる作品です。',
            ],

            // 10. FACTFULNESS (3件)
            [
                'book_title' => 'FACTFULNESS',
                'user_email' => 'suzuki@example.com',
                'rating' => 5,
                'comment' => '自分の知識がいかにドラマチックすぎる世界観に毒されていたかを思い知らされました。数字やデータで世界を見る大切さを学べます。',
            ],
            [
                'book_title' => 'FACTFULNESS',
                'user_email' => 'tanaka@example.com',
                'rating' => 5,
                'comment' => 'ポジティブな事実に基づいた世界の見方を提示してくれる希望の一冊。全人類が読むべきバイブルです。',
            ],
            [
                'book_title' => 'FACTFULNESS',
                'user_email' => 'sato@example.com',
                'rating' => 4,
                'comment' => '「ネガティブ本能」や「分断本能」など、人間が陥りやすい思考の罠が視覚的にわかりやすく解説されていて納得感があります。',
            ],

            // 11. コンテナ物語 (3件)
            [
                'book_title' => 'コンテナ物語',
                'user_email' => 'takahashi@example.com',
                'rating' => 5,
                'comment' => '「ただの金属の箱」が世界経済をどう変えたのかというイノベーションのドラマ。一見地味なテーマですが最高に面白かったです。',
            ],
            [
                'book_title' => 'コンテナ物語',
                'user_email' => 'yamada@example.com',
                'rating' => 4,
                'comment' => '規格化と標準化が持つ破壊的イノベーションの力を学べます。ビジネスパーソン全般に示唆に富む内容です。',
            ],
            [
                'book_title' => 'コンテナ物語',
                'user_email' => 'suzuki@example.com',
                'rating' => 4,
                'comment' => '物流の歴史からグローバリゼーションの裏側まで丁寧に描かれています。知的好奇心を満たしてくれる素晴らしい歴史書。',
            ],
        ];

        foreach ($reviewsData as $data) {
            $book = $bookMap->get($data['book_title']);
            $user = $userMap->get($data['user_email']);

            if ($book && $user) {
                Review::create([
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                    'rating' => $data['rating'],
                    'comment' => $data['comment'],
                ]);
            }
        }
    }
}
