<?php

namespace App\Http\Requests\Supplier;

use App\Http\Requests\Traits\WithPriceInputTrait;
use Illuminate\Foundation\Http\FormRequest;

class CreateSupplierRequest extends FormRequest
{
    use WithPriceInputTrait;

    protected array $priceInputKeys = [
        ['financial_summary', 'total_assets'],
        ['financial_summary', 'liabilities'],
    ];

    // I. Thông tin chung
    public $name;
    public $code;
    public $type;
    public $legal_status;
    public $head_office_address;

    // II.1 Thông tin Tổ chức / Doanh nghiệp
    public $registration_number;
    public $registration_issue_date;
    public $registration_issue_place;
    public $business_field;

    // II.2 Người đại diện theo pháp luật
    public $legal_representative_name;
    public $legal_representative_position;
    public $legal_representative_contact_phone;
    public $legal_representative_contact_email;

    // II. Thông tin cá nhân
    public $id_card_number;
    public $dob;
    public $permanent_address;
    public $education_background;
    public $military_status;
    public $has_criminal_record;

    // III. Năng lực và kinh nghiệm
    public $financial_summary;
    public $financial_reports;
    public $experiences;
    public $certificates;

    // IV. Ghi chú
    public $notes;

    public function rules(): array
    {
        return [
            // I. Thông tin chung
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:individual,organization,business'],
            'legal_status' => ['required', 'string'],
            'head_office_address' => ['required', 'string'],

            // II.1 Thông tin Tổ chức / Doanh nghiệp
            'registration_number' => ['nullable', 'string', 'max:100'],
            'registration_issue_date' => ['nullable', 'date'],
            'registration_issue_place' => ['nullable', 'string', 'max:255'],
            'business_field' => ['nullable', 'string'],

            // II.2 Người đại diện theo pháp luật
            'legal_representative_name' => ['nullable', 'string', 'max:255'],
            'legal_representative_position' => ['nullable', 'string', 'max:100'],
            'legal_representative_contact_phone' => ['nullable', 'string', 'max:20'],
            'legal_representative_contact_email' => ['nullable', 'email', 'max:255'],

            // II. Thông tin cá nhân
            'id_card_number' => ['nullable', 'string', 'max:50'],
            'dob' => ['nullable', 'date'],
            'permanent_address' => ['nullable', 'string'],
            'education_background' => ['nullable', 'string'],
            'military_status' => ['required_if:type,individual', 'nullable', 'in:sufficient,insufficient'],
            'has_criminal_record' => ['required_if:type,individual', 'nullable', 'in:0,1'],

            // III. Năng lực và kinh nghiệm
            'financial_summary' => ['nullable', 'array'],
            'financial_summary.*.year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'financial_summary.*.revenue' => ['nullable', 'string'],
            'financial_summary.*.total_assets' => ['nullable', 'string'],
            'financial_summary.*.liabilities' => ['nullable', 'string'],

            'financial_reports' => ['nullable', 'array'],
            'financial_reports.*' => ['file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],

            'experiences' => ['nullable', 'array'],
            'experiences.*.project_name' => ['nullable', 'string', 'max:255'],
            'experiences.*.price_value' => ['nullable', 'string'],
            'experiences.*.investor' => ['nullable', 'string', 'max:255'],
            'experiences.*.completion_time' => ['nullable', 'string', 'max:100'],
            'experiences.*.evidence_files' => ['nullable', 'array'],
            'experiences.*.evidence_files.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],

            'certificates' => ['nullable', 'array'],
            'certificates.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],

            // IV. Ghi chú
            'notes' => ['nullable', 'string'],
        ];
    }

    protected function passedValidation(): void
    {
        // I. Thông tin chung
        $this->name = $this->input('name');
        $this->code = $this->input('code');
        $this->type = $this->input('type');
        $this->legal_status = $this->input('legal_status');
        $this->head_office_address = $this->input('head_office_address');

        // II.1 Thông tin Tổ chức / Doanh nghiệp
        $this->registration_number = $this->input('registration_number');
        $this->registration_issue_date = $this->input('registration_issue_date');
        $this->registration_issue_place = $this->input('registration_issue_place');
        $this->business_field = $this->input('business_field');

        // II.2 Người đại diện theo pháp luật
        $this->legal_representative_name = $this->input('legal_representative_name');
        $this->legal_representative_position = $this->input('legal_representative_position');
        $this->legal_representative_contact_phone = $this->input('legal_representative_contact_phone');
        $this->legal_representative_contact_email = $this->input('legal_representative_contact_email');

        // II. Thông tin cá nhân
        $this->id_card_number = $this->input('id_card_number');
        $this->dob = $this->input('dob');
        $this->permanent_address = $this->input('permanent_address');
        $this->education_background = $this->input('education_background');
        $this->military_status = $this->input('military_status');
        $this->has_criminal_record = $this->input('has_criminal_record');

        // III. Năng lực và kinh nghiệm
        $this->financial_summary = $this->input('financial_summary');
        $this->financial_reports = $this->file('financial_reports');

        // Process experiences with evidence files
        $experiences = $this->input('experiences', []);
        if ($experiences) {
            foreach ($experiences as $index => $experience) {
                if ($this->hasFile("experiences.{$index}.evidence_files")) {
                    $experiences[$index]['evidence_files'] = $this->file("experiences.{$index}.evidence_files");
                }
            }
        }
        $this->experiences = $experiences;

        $this->certificates = $this->file('certificates');

        // IV. Ghi chú
        $this->notes = $this->input('notes');
    }

    public function authorize(): bool
    {
        return true;
    }
}
