<!-- Tiêu đề Thông tin người lập dự án -->
<!---------------------------------------------------------------------------------------->
<div class="row">
    <div class="col-lg-12">
        <div class="section-title">{{ __('lang.project_creator_info') }}</div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.creator_name') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->creator_name }}</span>
    </div>
</div>
<div class="row my-3">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.creator_phone') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->creator_phone }}</span>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.creator_email') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->creator_email }}</span>
    </div>
</div>
<!---------------------------------------------------------------------------------------->
<hr>
<!-- Nội dung dự án -->
<div class="row">
    <div class="col-lg-12">
        <div class="section-title">{{ __('lang.project_content') }}</div>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.project_name') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->project_name }}</span>
    </div>
</div>
<div class="row my-3">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.project_code') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->project_code }}</span>
    </div>
</div>
<div class="row my-3">
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="header-bold"> <strong>{{ __('lang.project_owner_name') }}:</strong></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->project_owner->investor_name ?? '' }}</span>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-md-6 pr-0">
        <label class="form-label"> <span
                class="header-bold"><strong>{{ __('lang.irc_certificate_number') }}</strong></label></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->irc_certificate_number }}</span>
    </div>
</div>
<div class="row my-3">
    <div class="col-lg-6 col-md-6 pr-0">
        <label class="form-label"> <span
                class="header-bold"><strong>{{ __('lang.irc_issue_date') }}</strong></label></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ convert_datetime($data->irc_issue_date, 'd/m/Y') }}</span>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-md-6 pr-0">
        <label class="form-label"> <span
                class="header-bold"><strong>{{ __('lang.project_location') }}</strong></label></span>
    </div>
    <div class="col-lg-6 col-md-6 pr-0">
        <span class="project_content">{{ $data->project_location }}</span>
    </div>
</div>
