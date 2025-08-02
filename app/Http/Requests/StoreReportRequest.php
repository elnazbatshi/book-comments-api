<?php

namespace App\Http\Requests;

use App\Models\Book;
use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

class StoreReportRequest extends FormRequest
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
            'reportable_id'=>'required|integer',
            'reportable_type' => 'required|string|in:' . Comment::class . ',' . Book::class,
            'content'=>'required',
            'user_name'=>'required',
        ];
    }
    public function messages(): array
    {
        return [
            'content.required' => 'لطفا دلیل گزارش را وارد کنید.',
        ];
    }
}
