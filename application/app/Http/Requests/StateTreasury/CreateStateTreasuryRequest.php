<?php

namespace App\Http\Requests\StateTreasury;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateStateTreasuryRequest extends FormRequest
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
            // 1. Thông tin đơn vị mở tài khoản
            'unit_name'             => 'required|max:255',
            'unit_code'             => 'nullable|max:50',
            'parent_agency'         => 'required|max:255',
            'contact_address'       => 'required|max:255',
            'phone'                 => 'required|max:20',
            'email'                 => 'nullable|email|max:255',

            // 2. Thông tin tài khoản
            'account_name'          => 'required|max:255',
            'account_number'        => 'required|max:50',
            'account_type'          => ['required', Rule::in(self::ACCOUNT_TYPE)],
            'currency_type'         => ['required', Rule::in(self::CURRENCY_TYPE)],
            'account_opened_at'     => 'required|date',

            // 3. Kho bạc Nhà nước
            'treasury_name'         => 'required|max:255',
            'treasury_code'         => 'nullable|max:50',
            'treasury_address'      => 'required|max:255',

            // 4. Người đại diện theo pháp luật
            'legal_representative_name'         => 'required|max:255',
            'legal_representative_position'     => 'required|max:100',
            'legal_representative_id'           => 'required|max:50',
            'legal_representative_issued_date'  => 'required|date',
            'legal_representative_issued_place' => 'required|max:255',

            // 5. Người ủy quyền (optional)
            'authorized_person_name'            => 'nullable|max:255',
            'authorized_person_position'        => 'nullable|max:100',
            'authorized_person_id'              => 'nullable|max:50',
            'authorized_person_issued_date'     => 'nullable|date',
            'authorized_person_issued_place'    => 'nullable|max:255',

            // 6. Thông tin liên hệ bổ sung
            'contact_phone' => 'required|max:20',
            'contact_email' => 'nullable|email|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            // 1
            'unit_name'                     => __('lang.unit_name'),
            'unit_code'                     => __('lang.unit_code'),
            'parent_agency'                 => __('lang.parent_agency'),
            'contact_address'               => __('lang.contact_address'),
            'phone'                         => __('lang.phone'),
            'email'                         => __('lang.email'),

            // 2
            'account_name'                  => __('lang.account_name'),
            'account_number'                => __('lang.account_number'),
            'account_type'                  => __('lang.account_type'),
            'currency_type'                 => __('lang.currency_type'),
            'account_opened_at'             => __('lang.account_opened_at'),

            // 3
            'treasury_name'                 => __('lang.treasury_name'),
            'treasury_code'                 => __('lang.treasury_code'),
            'treasury_address'              => __('lang.treasury_address'),

            // 4
            'legal_representative_name'     => __('lang.legal_representative_name'),
            'legal_representative_position' => __('lang.legal_representative_position'),
            'legal_representative_id'       => __('lang.legal_representative_id'),
            'legal_representative_issued_date'  => __('lang.legal_representative_issued_date'),
            'legal_representative_issued_place' => __('lang.legal_representative_issued_place'),

            // 5
            'authorized_person_name'        => __('lang.authorized_person_name'),
            'authorized_person_position'    => __('lang.authorized_person_position'),
            'authorized_person_id'          => __('lang.authorized_person_id'),
            'authorized_person_issued_date' => __('lang.authorized_person_issued_date'),
            'authorized_person_issued_place' => __('lang.authorized_person_issued_place'),

            // 6
            'contact_phone'                 => __('lang.contact_phone'),
            'contact_email'                 => __('lang.contact_email'),
        ];
    }

    public function failedValidation(Validator $validator)
    {

        $errors = $validator->errors();
        $messages = '';
        foreach ($errors->all() as $message) {
            $messages .= "<li>$message</li>";
        }
        abort(409, $messages);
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
}
