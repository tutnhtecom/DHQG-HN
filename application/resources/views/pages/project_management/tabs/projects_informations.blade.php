<div class="tab-pane fade show active" id="thongtin" role="tabpanel">
    <div class="section-title mt-4">
        {{ __('lang.project_info') }}
    </div>
    <div class="row">        
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->project_objectives ?? '' }}</span>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.project_size') }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->project_size ?? '' }}</span>
        </div>
    </div>
    <div class="row my-3">
        <div class="col-lg-6 col-md-6 ">
            <span class="header-bold content-title"><strong>{{ __('lang.start_date') . ': ' }}</strong></span>
            <span class="project_content">{{ isset($data->end_date) ? convert_datetime($data->start_date, 'd/m/Y') : '' }}</span>
        </div>
        <div class="col-lg-6 col-md-6" >
            <span class="header-bold content-title"><strong>{{ __('lang.end_date') . ': ' }}</strong></span>
            <span class="project_content">{{ isset($data->end_date) ? convert_datetime($data->end_date, 'd/m/Y') : '' }}</span>
        </div>
    </div>
    {{-- Có sử dụng đất không? --}}
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.land_usage_status') . ': ' }}</strong></span>
            <span class="project_content">{{ $data->land_usage == '0' ? __('lang.land_usage') : __('lang.land_not_usage') }}</span>
        </div>
    </div>
    {{-- Nhu cầu sử dụng đất:  --}}
    <div class="row">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.land_usage_form') . ': ' }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->land_usage_form ?? '' }}</span>
        </div>
    </div>
    {{-- Hình thức sử dụng đất:  --}}
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.land_usage_type') . ': ' }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ isset($data->land_usage_type) ? renderTypeText($data->land_usage_type, 'pm_type') : '' }}</span>
        </div>
    </div>
    {{-- Thông tin về công nghệ --}}
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.technology_info') . ': ' }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->technology_info ?? '' }}</span>
        </div>
    </div>
    {{-- Đề xuất ưu đãi, hỗ trợ đầu tư --}}
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.investment_incentives') . ': ' }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->investment_incentives ?? '' }}</span>
        </div>
    </div>
    {{-- Ghi chú --}}
    <div class="row my-3">
        <div class="col-lg-12 col-md-12 ">
            <span class="header-bold content-title"><strong>{{ __('lang.notes') . ': ' }}</strong></span>
        </div>
        <div class="col-lg-12 col-md-12 div_project_content">
            <span class="project_content">{{ $data->notes ?? '' }}</span>
        </div>
    </div>
</div>
