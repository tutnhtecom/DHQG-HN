<?php

namespace App\Http\Requests\AnnualCapitalPlan;

use App\Http\Requests\Traits\WithPriceInputTrait;
use Illuminate\Foundation\Http\FormRequest;

class CreateAnnualCapitalPlanRequest extends FormRequest
{
    use WithPriceInputTrait;

    private array $priceInputKeys = [
        // V - Tổng hợp nguồn vốn
        'total_investment',
        'central_budget',
        'local_budget',
        'oda_loan',

        // V - Các nguồn vốn khác
        ['other_capitals', 'amount'],

        // VI - Danh mục dự án
        ['projects', 'total_investment'],
        ['projects', 'allocation'],
    ];

    public function rules(): array
    {
        return [
            // I - Thông tin chung
            'agency_name' => 'required|string|max:255',
            'agency_code' => 'nullable|string|max:255',
            'agency_address' => 'nullable|string|max:255',
            'creator_name' => 'nullable|string|max:255',
            'creator_position' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',

            // II - Thông tin về kỳ kế hoạch
            'plan_year' => 'required|integer|min:1900|max:2100',
            'plan_created_date' => 'nullable|date',

            // III - Tình hình thực hiện kế hoạch năm trước
            'previous_summary' => 'nullable|string',
            'previous_limitations' => 'nullable|string',

            // III - Các chỉ tiêu kết quả đạt được
            'targets' => 'nullable|array',
            'targets.*.title' => 'required_with:targets|string|max:255',
            'targets.*.result' => 'nullable|string',

            // IV - Định hướng đầu tư công
            'investment_orientation' => 'nullable|string',
            'investment_goals' => 'nullable|string',

            // V - Tổng hợp nguồn vốn
            'total_investment' => 'nullable|numeric|min:0',
            'capital_analysis' => 'nullable|string',
            'central_budget' => 'nullable|numeric|min:0',
            'local_budget' => 'nullable|numeric|min:0',
            'oda_loan' => 'nullable|numeric|min:0',

            // V - Các nguồn vốn khác
            'other_capitals' => 'nullable|array',
            'other_capitals.*.source' => 'required_with:other_capitals|string|max:255',
            'other_capitals.*.amount' => 'required_with:other_capitals|numeric|min:0',

            // VI - Danh mục dự án
            'projects' => 'nullable|array',
            'projects.*.name' => 'required_with:projects|string|max:255',
            'projects.*.objective' => 'nullable|string',
            'projects.*.location' => 'nullable|string|max:255',
            'projects.*.scale' => 'nullable|string|max:255',
            'projects.*.total_investment' => 'nullable|numeric|min:0',
            'projects.*.capital_source' => 'nullable|string|max:255',
            'projects.*.duration' => 'nullable|string|max:255',
            'projects.*.allocation' => 'nullable|numeric|min:0',
            'projects.*.note' => 'nullable|string',

            // VII - Chỉ tiêu dự kiến kết quả
            'expected_results' => 'nullable|array',
            'expected_results.*.indicator' => 'required_with:expected_results|string|max:255',
            'expected_results.*.expected_value' => 'nullable|string|max:255',

            // VII - Giải pháp điều hành
            'management_solutions' => 'nullable|string',

            // VIII - Đề xuất kiến nghị
            'proposals' => 'nullable|string',
            'difficulties' => 'nullable|string',
            'proposed_solutions' => 'nullable|string',

            // File đính kèm
            'attachments' => 'nullable|array',
            'attachments.*.file' => 'nullable|file|max:10240',

            // Trạng thái
            'status' => 'nullable|in:draft,submitted,approved,rejected',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
