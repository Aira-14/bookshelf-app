<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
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
        return [
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

        /**
     * バリデーションメッセージ
     */
    public function messages(): array
    {
        return [
            'rating.required'  => '評価は必須です',
            'comment.required' => 'コメントは必須です',
            'comment.max'      => 'コメントは1000文字以内で入力してください',
        ];
    }
}
