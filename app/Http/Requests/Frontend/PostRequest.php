<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
        switch ($this->method()) {
            case 'POST': {
                    return [
                        'title' => 'required|string|max:255',
                        'desc' => 'required|string',
                        'category_id' => 'required|exists:categories,id',
                        'images' => 'required|array',
                        'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

                    ];
                }
            case 'PUT':
            case 'PATCH': {
                return [
                    'title' => 'required|string|max:255',
                    'desc' => 'required|string',
                    'category_id' => 'required|exists:categories,id',
                    'images' => 'nullable|array',
                    'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ];
            }
        }
    }
}
