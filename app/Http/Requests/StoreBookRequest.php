<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Only allow authenticated users to make this request
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Validation rules for creating a book
     */
    public function rules(): array
    {
        return [
            'title'  => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
        ];
    }
}
