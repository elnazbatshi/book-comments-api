<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'title'          => 'required',
            'description'    => 'required',
            'author_id'     => 'nullable|array',
            'category_id'   => 'nullable|array',
            'author_id.*'   => 'exists:authors,id',
            'category_id.*' => 'exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'عنوان کتاب را وارد کنید.',
            'description.required'     => 'توضیحات کتاب را وارد کنید.',
            'author_id.*.exists'     => 'نویسنده‌ای با این شناسه وجود ندارد.',
            'category_id.*.exists'   => 'دسته‌ای با این شناسه وجود ندارد.',
        ];
    }
}
