<!-- Tiêu đề Thông tin người lập dự án -->
<!---------------------------------------------------------------------------------------->
<div class="row mb-0">
    <div class="col-lg-12">
        <div class="section-title">{{ __('lang.project_creator_info') }}</div>
    </div>    
</div>
<hr class="m-0">
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.creator_name') }}"
            name="creator_name"
            :required="true"
            placeholder="Nhập {{ __('lang.creator_name') }}"
            value="{{ $data->creator_name ?? '' }}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.creator_phone') }}"
            name="creator_phone"
            :required="true"
            placeholder="Nhập {{ __('lang.creator_phone') }}"
            value="{{ $data->creator_phone ?? '' }}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.creator_email') }}"
            name="creator_email"
            :required="true"            
            placeholder="Nhập {{ __('lang.creator_email') }}"
            value="{{ $data->creator_email ?? '' }}"
        />
    </div>
</div>
<!---------------------------------------------------------------------------------------->
<!-- Nội dung dự án -->
<div class="row mt-3 mb-0">
    <div class="col-lg-12">
        <div class="section-title">{{ __('lang.project_content') }}</div>
    </div>
</div>
<hr class="m-0">
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.project_name') }}"
            name="project_name"
            :required="true"
            placeholder="Nhập {{ __('lang.project_name') }}"
            value="{{ $data->project_name ?? '' }}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.project_code') }}"
            name="project_code"
            :required="true"
            placeholder="Nhập {{ __('lang.project_code') }}"
            value="{{ $data->project_code ?? '' }}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.select
            label="{{ __('lang.project_owner') }}"
            name="project_owner_id"
            :required="true"
            :options="$project_owner"
            placeholder="-- {{ __('lang.project_owner') }} --"
            value="{{ $data->project_owner_id ?? ''}}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.irc_certificate_number') }}"
            name="irc_certificate_number"
            :required="true"
            placeholder="Nhập {{ __('lang.irc_certificate_number') }}"
            value="{{ $data->irc_certificate_number ?? '' }}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12">
        <x-form.input
            label="{{ __('lang.irc_issue_date') }}"
            name="irc_issue_date"
            :required="true"
            type="date"
            placeholder="{{ __('lang.irc_issue_date') }}"            
            value="{{$data->irc_issue_date ?? ''}}"
        />
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 ">
        <x-form.input
            label="{{ __('lang.project_location') }}"
            name="project_location"
            :required="false"
            placeholder="Nhập {{ __('lang.project_location') }}"
            value="{{ $data->project_location ?? '' }}"
        />
    </div>
</div>
<div class="row">
    {{-- Mục tiêu dự án --}}
    <div class="col-lg-12 col-md-12">
        <x-form.textarea
            label="{{ __('lang.project_objectives') }}"
            name="project_objectives"
            textarea_classes="auto-resize"
            value="{{ $data->project_objectives ?? '' }}"
            rows="2"
        />
    </div>
    {{-- Quy mô dự án --}}
    <div class="col-lg-12 col-md-12">
        <x-form.textarea
            label="{{ __('lang.project_size') }}"
            name="project_size"
            textarea_classes="auto-resize"
            value="{{ $data->project_size ?? '' }}"
            rows="2"
        />
    </div>
</div>
