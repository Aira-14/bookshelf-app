<?php

namespace Tests\Unit\Models;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 【検証】Genre <-> Book (多対多 / book_genre テーブル)
     * 1つのジャンルに複数の書籍が属しているリレーションの検証
     */
    public function test_genre_belongs_to_many_books(): void
    {
        $genre = Genre::factory()->create();
        $book = Book::factory()->create();

        $genre->books()->attach($book->id);

        $this->assertTrue($genre->books->contains($book));
        $this->assertEquals($book->id, $genre->books->first()->id);
    }
}
