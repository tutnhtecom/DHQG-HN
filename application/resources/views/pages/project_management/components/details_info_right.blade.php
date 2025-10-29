<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="thongtin-tab" data-bs-toggle="tab" data-bs-target="#thongtin"
            type="button">{{ __('lang.info') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tiendo-tab" data-bs-toggle="tab" data-bs-target="#tiendo" type="button">{{ __('lang.project_progress') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="hosophap-tab" data-bs-toggle="tab" data-bs-target="#hosophap" type="button">{{ __('lang.legal_documents') }}</button>
    </li>
</ul>

<div class="tab-content mt-3" id="myTabContent">
    <!-- TAB THÔNG TIN -->
    @include('pm::tabs.projects_informations')

    <!-- TAB TIẾN ĐỘ -->
    @include('pm::tabs.projects_process')

    <!-- TAB HỒ SƠ PHÁP LÝ -->
    @include('pm::tabs.projects_files')

</div>
