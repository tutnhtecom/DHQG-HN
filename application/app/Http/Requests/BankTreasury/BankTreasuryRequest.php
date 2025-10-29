<?php

namespace App\Http\Requests\BankTreasury;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class BankTreasuryRequest extends FormRequest
{    
    const ACCOUNT_TYPE = [
        'tai_khoan_tien_gui_thanh_toan',
        'tai_khoan_tien_gui_chuyen_thu',
        'tai_khoan_tien_gui_chuyen_chi',
        'tai_khoan_tam_giu_tam_thu',
        'tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban',
        'tai_khoan_tam_ung_hoan_ung',
        'tai_khoan_du_toan'
    ];
    const CURRENCY_TYPE = ['VND', 'FOREIGN'];
    public function authorize(): bool
    {
        return true;
    }   
    public function rules(): array
    {        
        return [
            'unit_name'                         => 'required|max:255',
            'unit_code'                         => 'nullable|max:255',
            'unit_address'                      => 'nullable|max:255',
            'account_name'                      => 'required|max:255',
            'account_number'                    => 'required|max:255',
            'account_type'                      => ['required', Rule::in(self::ACCOUNT_TYPE)],
            'currency_type'                     => ['required', Rule::in(self::CURRENCY_TYPE)],
            'account_open_date'                 => 'nullable|date',
            'bank_name'                         => 'required|max:255',
            'bank_branch'                       => 'nullable|max:255',
            'bank_branch_address'               => 'nullable|max:255',
            'representative_name'               => 'required|max:255',
            'representative_position'           => 'nullable|max:255',
            'representative_id_number'          => 'required|max:255',
            'representative_id_issue_date'      => 'nullable|date',
            'representative_id_issue_place'     => 'nullable|max:255',
            'authorized_name'                   => 'nullable|max:255',
            'authorized_position'               => 'nullable|max:255',
            'authorized_id_number'              => 'nullable|max:255',
            'authorized_id_issue_date'          => 'nullable|date',
            'authorized_id_issue_place'         => 'nullable|max:255',
            'contact_phone'                     => 'nullable|max:20',
            'contact_email'                     => 'nullable|email|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'unit_name'                     => __('lang.unit_name'),
            'unit_code'                     => __('lang.unit_code'),
            'unit_address'                  => __('lang.unit_address'),
            'account_name'                  => __('lang.account_name'),
            'account_number'                => __('lang.account_number'),
            'account_type'                  => __('lang.account_type'),
            'currency_type'                 => __('lang.currency_type'),
            'account_open_date'             => __('lang.account_open_date'),
            'bank_name'                     => __('lang.bank_name'),
            'bank_branch'                   => __('lang.bank_branch'),
            'bank_branch_address'           => __('lang.bank_branch_address'),
            'representative_name'           => __('lang.representative_name'),
            'representative_position'       => __('lang.representative_position'),
            'representative_id_number'      => __('lang.representative_id_number'),
            'representative_id_issue_date'  => __('lang.representative_id_issue_date'),
            'representative_id_issue_place' => __('lang.representative_id_issue_place'),
            'authorized_name'               => __('lang.authorized_name'),
            'authorized_position'           => __('lang.authorized_position'),
            'authorized_id_number'          => __('lang.authorized_id_number'),
            'authorized_id_issue_date'      => __('lang.authorized_id_issue_date'),
            'authorized_id_issue_place'     => __('lang.authorized_id_issue_place'),
            'contact_phone'                 => __('lang.contact_phone'),
            'contact_email'                 => __('lang.contact_email'),            
        ];
    }
    public function messages(): array
    {
        return [
            'required' => ':attribute ' . __('lang.is_required'),
            'max'      => ':attribute ' . __('lang.max_length'),
            'in'       => ':attribute ' . __('lang.in_invalid'),
            'date'     => ':attribute ' . __('lang.invalid_date'),
            'email'    => ':attribute ' . __('lang.invalid_email'),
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
