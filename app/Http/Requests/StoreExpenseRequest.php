<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled by CheckRole/Policy
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('expense_categories', 'id')->where('is_active', 1),
            ],
            'vendor_id' => 'nullable|exists:vendors,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ];
    }
}
