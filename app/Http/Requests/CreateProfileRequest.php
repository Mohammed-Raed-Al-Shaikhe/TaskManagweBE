<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProfileRequest extends FormRequest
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
            //'user_id' => 'required | exists:users,id',
            'phone' => 'required | string | min:10 | max:10',
            'address' => 'nullable | string | max:100',
            'date_of_birth' => 'nullable | date',
            'bio' => 'nullable | string',
            'image' => 'required | image | mimes:png,jpg,jpeg,gif | max:2048'
        ];
    }
}
