<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodValidation extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'old_price' => 'nullable|integer|min:0',
            'category' => 'required|string',
            'image' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'price.required' => 'Vui lòng nhập giá món ăn.',
            'price.integer' => 'Giá món ăn phải là số.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
            'old_price.integer' => 'Giá cũ phải là số.',
            'old_price.min' => 'Giá cũ không được nhỏ hơn 0.',
            'category.required' => 'Vui lòng chọn danh mục.',
            'image.required' => 'Vui lòng nhập link hình ảnh.',
        ];
    }
}
