<?php

namespace App\Http\Requests;

use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->parent_id) {
                $parent = Comment::find($this->parent_id);
                if ($parent && $parent->article_id !== (int) $this->route('article')->id) {
                    $validator->errors()->add('parent_id', 'Parent comment does not belong to this article.');
                }
            }
        });
    }
}