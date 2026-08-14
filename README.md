# 書籍レビューアプリ

書籍の登録、ジャンル管理、レビュー投稿、お気に入り機能、レビューへの「いいね」機能を備えた本好きの交流を目的としたWebアプリケーションです。

---

## 使用技術

### バックエンド / サーバーサイド
- **PHP**: 8.2
- **Framework**: Laravel 10.x
- **Authentication**: Laravel Fortify

### フロントエンド
- **HTML5 / Blade**
- **CSS Framework**: Tailwind CSS v3.4
- **JavaScript Framework**: Alpine.js

### データベース / ミドルウェア
- **Database**: MySQL 8.0
- **DB Management**: phpMyAdmin

### 開発環境
- **Container**: Docker / Docker Compose
- **Environment Management**: Laravel Sail

---

## 環境構築手順

Gitリポジトリからクローンし、Docker（Laravel Sail）を用いてローカル環境を構築する手順です。

### 0. 前提条件
- Docker Desktop がインストールされ、起動していること
- (Windows の場合) WSL2 環境で操作すること

---

### 1. リポジトリのクローン
本リポジトリをクローンし、プロジェクトディレクトリに移動します。

```bash
git clone https://github.com/Aira-14/bookshelf-app.git bookshelf-app
cd bookshelf-app
```

---

### 2. .env ファイル作成と設定
環境変数ファイルをテンプレートからコピーします。

```bash
cp .env.example .env
```

---

### 3.env ファイルの確認
.env ファイルを開き、以下の設定になっているか確認・修正してください。
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

---

### 4. Composer パッケージのインストール
Docker コンテナ（Laravel Sail）を起動するために、一過性の Docker コンテナを使って依存関係（vendor）をインストールします。

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer install
```

---

### 5. Laravel Sail の別名設定 (エイリアス登録) ※任意
ターミナルで sail コマンドを短縮利用するための設定です。
```bash
# zsh の場合
echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.zshrc
source ~/.zshrc
```

```bash
# bash の場合
echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc
source ~/.bashrc
```

---

### 6. コンテナの起動
Docker コンテナをバックグラウンドで起動します。
```bash
sail up -d
```

---

### 7. アプリケーションキーの生成
.env の APP_KEY を生成します。
```bash
sail artisan key:generate
```

---

### 8. フロントエンド依存パッケージのインストールとビルド
npm パッケージ（Tailwind CSS, Alpine.js 等）のインストールとアセットのビルドを行います。
```bash
sail npm install
sail npm run build
```
(開発時にリアルタイムでビルドする場合は sail npm run dev を実行してください)

### 9. マイグレーションと初期データ（Seeder）の投入
データベース構造を構築し、テストデータを一括投入します
```bash
sail artisan migrate:fresh --seed
```

---

## 動作確認とアクセス URL
- **Web アプリケーション**: http://localhost
- **phpMyAdmin (DB管理)**: http://localhost:8080

---

## テストの実行 (Unit / Feature Tests)
すべてのモデルテスト・機能テストを実行するには、以下のコマンドを叩きます。
```bash
sail artisan test
```

Unit テストのみを実行する場合:
```bash
sail artisan test --testsuite=Unit
```

---

## APIエンドポイント一覧
- GET /api/v1/books
- GET /api/v1/books/{book}
- POST /api/v1/books
- PUT /api/v1/books/{book}
- DELETE /api/v1/books/{book}

---

## ER図
```mermaid
erDiagram
users {
　BIGINT_UNSIGNED id PK
　VARCHAR_255 name
　VARCHAR_255 email
　TIMESTAMP email_verified_at
　VARCHAR_255 password
　VARCHAR_100 remember_token
　TIMESTAMP created_at
　TIMESTAMP dated_at
}

genres {
    BIGINT_UNSIGNED id PK
    VARCHAR_255 name
    TIMESTAMP created_at
    TIMESTAMP updated_at
}

books {
    BIGINT_UNSIGNED id PK
    VARCHAR_255 title
    VARCHAR_255 author
    VARCHAR_13 isbn
    DATE published_date
    TEXT description
    VARCHAR_2048 image_url
    BIGINT_UNSIGNED user_id FK
    TIMESTAMP created_at
    TIMESTAMP updated_at
}

reviews {
    BIGINT_UNSIGNED id PK
    BIGINT_UNSIGNED user_id FK
    BIGINT_UNSIGNED book_id FK
    TINYINT_UNSIGNED rating
    TEXT comment
    TIMESTAMP created_at
    TIMESTAMP updated_at
}

book_genre {
    BIGINT_UNSIGNED book_id PK_FK
    BIGINT_UNSIGNED genre_id PK_FK
}

favorites {
    BIGINT_UNSIGNED user_id PK_FK
    BIGINT_UNSIGNED book_id PK_FK
    TIMESTAMP created_at
    TIMESTAMP updated_at
}

review_likes {
    BIGINT_UNSIGNED user_id PK_FK
    BIGINT_UNSIGNED review_id PK_FK
    TIMESTAMP created_at
    TIMESTAMP updated_at
}

%% リレーション関係の定義
users ||--o{ books : "registers"
users ||--o{ reviews : "writes"
books ||--o{ reviews : "has"

%% 中間テーブル（多対多）の関係
books ||--o{ book_genre : "has"
genres ||--o{ book_genre : "belongs_to"

users ||--o{ favorites : "favorites"
books ||--o{ favorites : "favorited_by"

users ||--o{ review_likes : "likes"
reviews ||--o{ review_likes : "liked_by"
```

---

## 作成者
千葉　愛羅
