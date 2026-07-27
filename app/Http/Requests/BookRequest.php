<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    /**
     * リクエストの認可
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルール
     */
    public function rules(): array
    {
        $bookId = $this->route('book')?->id;

        return [
            'title'          => ['required', 'string', 'max:255'],
            'author'         => ['required', 'string', 'max:255'],
            'isbn'           => ['required', 'digits:13', Rule::unique('books', 'isbn')->ignore($bookId),],
            'published_date' => ['required', 'date'],
            'description'    => ['nullable','string'],
            'genres'         => ['required', 'array', 'min:1'],
            'genres.*'       => ['exists:genres,id'],
            'image_url'      => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * バリデーションメッセージ
     */
    public function messages(): array
    {
        return [
            'title.required'          => 'タイトルは必須です。',
            'title.max:255'           => 'タイトルは255文字以内で入力してください。',
            'author.required'         => '著者は必須です。',
            'author.max'              => '著者名は255文字以内で入力してください。',
            'isbn.required'           => 'ISBNは必須です。',
            'isbn.digits'             => 'ISBNは13桁で入力してください。',
            'isbn.unique'             => 'そのISBNは既に使用されています。',
            'published_date.required' => '出版日は必須です。',
            'published_date.date'     => '出版日は有効な日付形式で入力してください。',
            'genres.required'         => 'ジャンルは1つ以上選択してください。',
            'genres.min'              => 'ジャンルは1つ以上選択してください。',
            'image_url.url'           => '画像URLは有効なURL形式で入力してください。',
            'image_url.max'           => '画像URLは255文字以内で入力してください。',
        ];
    }

}
