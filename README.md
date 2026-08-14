##ER図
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