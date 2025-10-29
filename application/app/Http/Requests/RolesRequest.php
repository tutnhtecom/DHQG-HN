<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RolesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'role_name'   => 'required|max:255',
            'role_slug'   => 'required|max:100|unique:sys_roles,role_slug',            
        ];
    }

    public function attributes()
    {
        return [
            'role_name'   => __('lang.role_name'),
            'role_slug'   => __('lang.role_slug'),            
        ];
    }

    public function messages()
    {
        return [
            'role_name.required' => __('lang.validation.required', ['attribute' => __('lang.role_name')]),
            'role_name.max'      => __('lang.validation.max', ['attribute' => __('lang.role_name')]),

            'role_slug.required' => __('lang.validation.required', ['attribute' => __('lang.role_slug')]),
            'role_slug.max'      => __('lang.validation.max', ['attribute' => __('lang.role_slug')]),
            'role_slug.unique'   => __('lang.validation.unique', ['attribute' => __('lang.role_slug')]),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Dữ liệu không hợp lệ',
            'errors'  => $validator->errors()
        ], 422));
    }
}
