<?php

namespace App\Http\Requests;

use App\Http\Requests\Traits\WithPriceInputTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class FundingSourcesRequest extends FormRequest
{     
    use WithPriceInputTrait;
    private array $priceInputKeys = [
       'total_allocated_amount', 'disbursed_amount','remaining_amount',    
    ];
    
    const TYPES = [
        'ngan_sach_trung_uong',
        'ngan_sach_dia_phuong',
        'von_oda',
        'von_vay_uu_dai_nuoc_ngoai',
        'von_trai_phieu_chinh_phu',
        'von_vay_thuong_mai',
        'von_doanh_nghiep',
        'von_vay_khac',
        'von_doi_ung',
    ];
    const STATUS = [
        'da_giai_ngan',
        'dang_cho_giai_ngan',
        'da_su_dung_het',
    ];
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'                  => ['required', 'max:255'],
            'code'                  => ['required', 'max:50'],
            'types'                 => ['required', Rule::in(self::TYPES)],
            'plan_year'             => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 10)],
            'decision_number'       => ['required', 'max:100'],
            'decision_date'         => ['required', 'date', 'before_or_equal:today'],
            'issuing_authority'     => ['nullable', 'max:255'],
            'decision_file'         => ['nullable', 'max:500'],
            'total_allocated_amount'=> ['required', 'numeric', 'min:0', 'max:999999999999999999.99'],
            'status'                => ['required', Rule::in(self::STATUS)],
            'disbursed_amount'      => ['nullable', 'numeric', 'min:0', 'lte:total_allocated_amount'],
            'remaining_amount'      => ['nullable', 'numeric', 'min:0', 'lte:total_allocated_amount'],
            'purpose'               => ['nullable', 'max:65535'],
            'management_unit'       => ['nullable', 'max:255'],
            'notes'                 => ['nullable', 'max:65535'],            
        ];

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'name'                      => __('lang.funding_name'),
            'code'                      => __('lang.funding_code'),
            'types'                     => __('lang.funding_types'),
            'plan_year'                 => __('lang.funding_plan_year'),
            'decision_number'           => __('lang.decision_number'),
            'decision_date'             => __('lang.funding_decision_number'),
            'issuing_authority'         => __('lang.funding_decision_date'),
            'decision_file'             => __('lang.funding_issuing_authority'),
            'total_allocated_amount'    => __('lang.funding_total_allocated_amount'),
            'status'                    => __('lang.funding_status'),
            'disbursed_amount'          => __('lang.funding_disbursed_amount'),
            'remaining_amount'          => __('lang.funding_remaining_amount'),
            'purpose'                   => __('lang.funding_purpose'),
            'management_unit'           => __('lang.funding_management_unit'),
            'notes'                     => __('lang.funding_notes'),            
        ];
    }

    public function messages(): array
    {
        return [
            'required'          => ':attribute ' . __('lang.is_required'),
            'max'               => ':attribute ' . __('lang.max_length'),
            'in'                => ':attribute ' . __('lang.in_invalid'),
            'date'              => ':attribute ' . __('lang.invalid_date'),
            'email'             => ':attribute ' . __('lang.invalid_email'),
            '*.lte'             => ':attribute ' . __('lang.not_exceed_value') . ' :value',
            '*.before_or_equal' => __('lang.decision_date_not_after_today'),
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
