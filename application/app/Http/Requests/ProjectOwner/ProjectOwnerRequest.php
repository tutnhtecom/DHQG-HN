<?php

namespace App\Http\Requests\ProjectOwner;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ProjectOwnerRequest extends FormRequest
{
    const INVESTOR_TYPES = [
        'doanh_nghiep_viet_nam',
        'nha_dau_tu_nuoc_ngoai',
        'to_chuc_kinh_te_co_von_dau_tu_nuoc_ngoai',
        'ca_nhan_viet_nam',
        'ca_nhan_nuoc_ngoai',
        'lien_danh_nha_dau_tu'
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'investor_name'             => ['required', 'string', 'max:255'],
            'investor_type'             => ['required', Rule::in(self::INVESTOR_TYPES)],
            'business_code'             => ['nullable', 'string', 'max:255'],
            'head_office_address'       => ['nullable', 'string', 'max:255'],
            'contact_phone'             => ['nullable', 'string', 'max:20'],
            'contact_email'             => ['nullable', 'email', 'max:255'],
            'legal_documents'           => ['nullable', 'array'],
            'legal_documents.*'         => ['file', 'mimes:pdf,doc,docx,jpg,png', 'max:2048'],

            'equity_capital'            => ['nullable', 'numeric', 'min:0'],
            'capital_mobilization_plan' => ['nullable', 'string'],
            'financial_documents'       => ['nullable', 'array'],
            'financial_documents.*'     => ['file', 'mimes:pdf,doc,docx,jpg,png', 'max:2048'],

            'similar_projects_count'    => ['nullable', 'integer', 'min:0'],
            'experience_description'    => ['nullable', 'string'],
            'experience_documents'      => ['nullable', 'array'],
            'experience_documents.*'    => ['file', 'mimes:pdf,doc,docx,jpg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'investor_name'             => __('lang.investor_name'),
            'investor_type'             => __('lang.investor_type'),
            'business_code'             => __('lang.business_code'),
            'head_office_address'       => __('lang.head_office_address'),
            'contact_phone'             => __('lang.contact_phone'),
            'contact_email'             => __('lang.contact_email'),
            'legal_documents'           => __('lang.legal_documents'),
            'equity_capital'            => __('lang.equity_capital'),
            'capital_mobilization_plan' => __('lang.capital_mobilization_plan'),
            'financial_documents'       => __('lang.financial_documents'),
            'similar_projects_count'    => __('lang.similar_projects_count'),
            'experience_description'    => __('lang.experience_description'),
            'experience_documents'      => __('lang.experience_documents'),
        ];
    }
    public function messages(): array
    {
        return [
            'required' => __('validation.required', ['attribute' => ':attribute']),
            'max'      => __('validation.max.string', ['attribute' => ':attribute']),
            'email'    => __('validation.email', ['attribute' => ':attribute']),
            'in'       => __('validation.in', ['attribute' => ':attribute']),
            'numeric'  => __('validation.numeric', ['attribute' => ':attribute']),
            'integer'  => __('validation.integer', ['attribute' => ':attribute']),
            'file'     => __('validation.file', ['attribute' => ':attribute']),
            'mimes'    => __('validation.mimes', ['attribute' => ':attribute']),
            'min'      => __('validation.min.numeric', ['attribute' => ':attribute']),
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
