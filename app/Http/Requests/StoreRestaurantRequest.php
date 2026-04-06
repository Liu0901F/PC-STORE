<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantRequest extends FormRequest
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
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'ingredients' => 'nullable|string',
            'image' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'description.required' => 'Vui lòng nhập mô tả.',
            'price.required' => 'Vui lòng nhập giá.',
            'price.numeric' => 'Giá phải là một số.',
            'category.required' => 'Vui lòng chọn danh mục.',
        ];
    }
}
