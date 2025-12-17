<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a new task.
     * Due date must be today or later.
     */

    public function rules(): array
    {
        return [
            'description' => 'required|string|max:255',
            'due_date'    => 'nullable|date|after_or_equal:today',
        ];

    }
}
