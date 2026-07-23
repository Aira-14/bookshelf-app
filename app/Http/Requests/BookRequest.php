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
            'description'    => ['nullable','string','max:1000'],
            'genres'         => ['required', 'array', 'min:1'],
            'genres.*'       => ['exists:genres,id'],
            'image_url'      => ['nullable', 'image', 'max:2048'],
        ];
    }

    /**
     * バリデーションメッセージ
     */
    public function messages(): array
    {
        return [
            'title.required'          => 'タイトルは必須です',
            'author.required'         => '著者は必須です',
            'isbn.required'           => 'ISBNは必須です',
            'isbn.digits'             => 'ISBNは13桁で入力してください',
            'isbn.unique'             => 'そのISBNは既に登録されています',
            'published_date.required' => '出版日は必須です',
            'description'             => '説明は1000文字以内で入力してください',
            'genres.required'         => 'ジャンルは1つ以上選択してください',
            'genres.min'              => 'ジャンルは1つ以上選択してください',
        ];
    }

}
