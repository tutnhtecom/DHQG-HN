<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRolesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules()
    {
        $id = $this->route('id'); // hoặc $this->id nếu route truyền id theo URL

        return [
            'role_name' => 'required|max:255',
            'role_slug' => [
                'required',
                'max:100',
                Rule::unique('sys_roles', 'role_slug')->ignore($id),
            ],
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
    public function attributes()
    {
        return [
            'role_name' => __('lang.role_name'),
            'role_slug' => __('lang.role_slug'),
        ];
    }
}
