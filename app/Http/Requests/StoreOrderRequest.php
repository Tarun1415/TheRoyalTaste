<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'table_number' => [
                'required',
                'integer',
                'min:1',
                Rule::exists('restaurant_tables', 'table_number')->where('is_active', true),
            ],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,16}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.instructions' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'table_number.exists' => 'This table number is invalid or currently inactive. Please scan a valid table QR code.',
            'phone.regex' => 'Please enter a valid 8 to 16 digit phone number.',
            'items.min' => 'Your cart must contain at least one item.',
        ];
    }
}
