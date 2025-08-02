<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookSuggestion extends FormRequest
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
            'user_name'=>'required' ,
            'title'=>'required',
            'author'=>'required',
            'reason'=>'nullable'
        ];
    }

    public function Message():array
    {
        return[
            'user_name.required'=>'نام خود را برای ثبت نظر وارد کنید',
            'title.required'=>'نام کتاب وارد شود.',
            'author.required'=>'نام نویسنده وارد شود .',
        ];
    }
}
