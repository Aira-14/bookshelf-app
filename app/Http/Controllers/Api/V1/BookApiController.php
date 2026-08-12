<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\BookIndexRequest;
use App\Http\Requests\Api\V1\StoreBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;
use App\Http\Resources\V1\BookDetailResource;
use App\Http\Resources\V1\BookListResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class BookApiController extends Controller
{
    /**
     * GET /api/v1/books
     * 書籍一覧を取得
     */
    public function index(BookIndexRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $query = Book::query()
            ->with(['genres'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // キーワード検索
        if (! empty($validated['keyword'])) {
            $keyword = $validated['keyword'];
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('author', 'like', "%{$keyword}%");
            });
        }

        // ジャンル絞り込み
        if (! empty($validated['genre_id'])) {
            $query->whereHas('genres', function ($q) use ($validated) {
                $q->where('genres.id', $validated['genre_id']);
            });
        }

        $perPage = $validated['per_page'] ?? 20;
        $books = $query->orderBy('id', 'desc')->paginate($perPage);

        return BookListResource::collection($books);
    }

    /**
     * GET /api/v1/books/{book}
     * 書籍詳細を取得
     */
    public function show(Book $book): BookDetailResource
    {
        $book->load(['genres', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        return new BookDetailResource($book);
    }

    /**
     * POST /api/v1/books
     * 書籍を新規登録
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $book = DB::transaction(function () use ($validated) {
            $book = Book::create([
                'user_id' => $validated['user_id'],
                'title' => $validated['title'],
                'author' => $validated['author'],
                'isbn' => $validated['isbn'],
                'published_date' => $validated['published_date'],
                'description' => $validated['description'] ?? null,
                'image_url' => $validated['image_url'] ?? null,
            ]);

            $book->genres()->sync($validated['genres']);

            return $book;
        });

        $book->load(['genres', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        return response()->json([
            'message' => '書籍を登録しました。',
            'data' => new BookDetailResource($book),
        ], 201);
    }

    /**
     * PUT /api/v1/books/{book}
     * 書籍を更新
     */
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($book, $validated) {
            $book->update([
                'user_id' => $validated['user_id'],
                'title' => $validated['title'],
                'author' => $validated['author'],
                'isbn' => $validated['isbn'],
                'published_date' => $validated['published_date'],
                'description' => $validated['description'] ?? null,
                'image_url' => $validated['image_url'] ?? null,
            ]);

            $book->genres()->sync($validated['genres']);
        });

        $book->load(['genres', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        return response()->json([
            'message' => '書籍情報を更新しました。',
            'data' => new BookDetailResource($book),
        ], 200);
    }

    /**
     * DELETE /api/v1/books/{book}
     * 書籍を削除
     */
    public function destroy(Book $book): JsonResponse
    {
        DB::transaction(function () use ($book) {
            if (method_exists($book, 'favoritedByUsers')) {
                $book->favoritedByUsers()->detach();
            }

            if (method_exists($book, 'reviews')) {
                $book->reviews()->delete();
            }

            $book->delete();
        });

        return response()->json([
            'message' => '書籍を削除しました。',
        ], 200);
    }
}
