<?php

namespace App\Http\Requests\ProjectManagement;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProjectManagementRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'creator_name'              => 'required|string|max:255',
            'creator_phone'             => 'required|string|max:20',
            'creator_email'             => 'required|email|max:255',
            'project_name'              => 'required|string|max:255',
            'project_code'              => 'required|string|max:150',
            'project_owner_id'          => 'required|integer|exists:project_owners,id',
            'irc_certificate_number'    => 'required|string|max:100',
            'irc_issue_date'            => 'nullable|date',
            'project_location'          => 'nullable|string|max:255',
            'project_objectives'        => 'nullable|string',
            'project_size'              => 'nullable|string',
            'funding_source_id'         => 'nullable|integer|exists:funding_sources,id',
            'start_date'                => 'nullable|date',
            'end_date'                  => 'nullable|date|after_or_equal:start_date',
            'land_usage'                => 'nullable|in:0,1',
            'land_usage_form'           => 'nullable|string|max:255',
            'land_usage_type'           => 'nullable|string|max:255',                        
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
            'after_or_equal'    => ':attribute ' . __('lang.date_after_or_equal'),
            'exists'            => ':attribute ' . __('lang.not_exist'),
        ];
    }

    public function attributes(): array
    {
        return [
            'creator_name'              => __('lang.creator_name'),          // Họ tên người lập hồ sơ
            'creator_phone'             => __('lang.creator_phone'),         // SĐT người lập hồ sơ
            'creator_email'             => __('lang.creator_email'),         // Email người lập hồ sơ
            'project_name'              => __('lang.project_name'),          // Tên dự án đầu tư
            'project_code'              => __('lang.project_code'),          // Mã dự án đầu tư
            'project_owner_id'          => __('lang.project_owner_id'),      // Mã chủ đầu tư
            'irc_certificate_number'    => __('lang.irc_certificate_number'),// Số giấy chứng nhận IRC
            'irc_issue_date'            => __('lang.irc_issue_date'),        // Ngày cấp IRC
            'project_location'          => __('lang.project_location'),      // Địa điểm thực hiện dự án
            'project_objectives'        => __('lang.project_objectives'),    // Mục tiêu dự án
            'project_size'              => __('lang.project_size'),          // Quy mô dự án
            'funding_source_id'         => __('lang.funding_source_id'),     // ID nguồn vốn
            'start_date'                => __('lang.start_date'),            // Thời gian bắt đầu
            'end_date'                  => __('lang.end_date'),              // Thời gian hoàn thành
            'land_usage'                => __('lang.land_usage'),            // Có sử dụng đất không
            'land_usage_form'           => __('lang.land_usage_form'),       // Nhu cầu sử dụng đất
            'land_usage_type'           => __('lang.land_usage_type'),       // Hình thức sử dụng đất
            'technology_info'           => __('lang.technology_info'),       // Thông tin công nghệ
            'investment_incentives'     => __('lang.investment_incentives'), // Đề xuất ưu đãi, hỗ trợ
            'notes'                     => __('lang.notes'),                 // Ghi chú            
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
