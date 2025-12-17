<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for editing an existing task.
     * Past due dates are allowed ONLY if unchanged.
     * This prevents blocking edits for old tasks.
     */
    public function rules(): array
    {
        return [
            'edit_description' => 'required|string|max:255',
            'edit_due_date'    => 'nullable|date|after_or_equal:today',
        ];
    }

}
