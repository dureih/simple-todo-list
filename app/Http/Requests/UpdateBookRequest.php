<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Only allow the owner of the book to update
     */
    public function authorize(): bool
    {
        $book = $this->route('book');
        return $book && $book->user_id === auth()->id();
    }

    /**
     * Validation rules for updating a book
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
