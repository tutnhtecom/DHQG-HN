<?php

namespace App\Http\Requests\BidPackageManagement;

use App\Http\Requests\Traits\WithPriceInputTrait;
use App\Models\BidPackageManagement;
use Illuminate\Foundation\Http\FormRequest;

class CreateBidPackageRequest extends FormRequest
{
    use WithPriceInputTrait;

    private array $priceInputKeys = [
        'price',
        ['phases', 'price'],
        ['additional_purchases', 'estimated_price'],
    ];

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:bid_package_management,code',
            'e_tbmt' => 'required|string|max:100',
            'project' => 'required|string|max:255',
            'content' => 'required|string',
            'price' => 'required|numeric|min:0',
            'capital_source' => 'required|string',
            'contract_type' => 'required|string|in:' . implode(',', array_keys(BidPackageManagement::CONTRACT_TYPES)),
            'selection_method' => 'required|string|in:' . implode(',', array_keys(BidPackageManagement::SELECTION_METHODS)),
            'contractor_selection_method' => 'required|string|in:' . implode(',', array_keys(BidPackageManagement::CONSTRACTOR_SELECTION_METHODS)),
            'phases' => 'required|array|min:1',
            'phases.*.title' => 'required|string|max:255',
            'phases.*.price' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_monitored' => 'required|in:0,1',
            'has_additional_purchase' => 'required|in:0,1',

            // Technical requirements
            'technical_requirements' => 'required|array|min:1',
            'technical_requirements.*.title' => 'required|string|max:255',
            'technical_requirements.*.content' => 'required_without:technical_requirements.*.file_path|string|nullable',
            'technical_requirements.*.file_path' => 'required_without:technical_requirements.*.content|file|max:10240|nullable',

            // Process timeline
            'plan_start_date' => 'required|date',
            'plan_end_date' => 'required|date|after_or_equal:plan_start_date',

            'prepare_start_date' => 'required|date',
            'prepare_end_date' => 'required|date|after_or_equal:prepare_start_date',

            'release_start_date' => 'required|date',
            'release_end_date' => 'required|date|after_or_equal:release_start_date',

            'submission_deadline' => 'required|date',
            'submission_time' => 'required|date_format:H:i',

            'opening_date' => 'required|date',

            'evaluation_start_date' => 'required|date',
            'evaluation_end_date' => 'required|date|after_or_equal:evaluation_start_date',

            'approval_date' => 'required|date',

            // Optional notes
            'notes' => 'nullable|string',
        ];

        if ($this->input('has_additional_purchase') === '1') {
            $rules['additional_purchases.*.content'] = 'required|string|max:255';
            $rules['additional_purchases.*.estimated_price'] = 'required|numeric|min:0';
        }

        return $rules;
    }

    protected function passedValidation(): void
    {
        //
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu',
            'additional_purchases.required_if' => 'Vui lòng thêm ít nhất một nội dung mua thêm',
            'technical_requirement.*.content.required_without' => 'Vui lòng nhập nội dung hoặc đính kèm file',
            'technical_requirement.*.file_path.required_without' => 'Vui lòng nhập nội dung hoặc đính kèm file',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
