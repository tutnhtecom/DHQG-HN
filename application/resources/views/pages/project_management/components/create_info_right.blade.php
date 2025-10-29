<div class="row mt-3 mb-0">
    <div class="col-lg-12">
        <div class="col-lg-12 section-title">
            {{ __('lang.project_info') }}
        </div>
        <hr class="m-0">
        {{-- Thời gian bắt đầu và Thời gian kết thúc --}}
        <div class="row my-3">
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    type="date"
                    label="{{ __('lang.pm_start_date') }}"
                    name="start_date"
                    :required="true"
                    placeholder="{{ __('lang.pm_start_date') }}"
                    value="{{ $data->start_date ?? '' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    type="date"
                    label="{{ __('lang.pm_end_date') }}"
                    name="end_date"
                    :required="true"
                    placeholder="{{ __('lang.pm_end_date') }}"
                    value="{{ $data->end_date ?? '' }}"
                />
            </div>
        </div>
        {{-- Nguồn vốn và Có sử dụng đất hay không --}}
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.funding_source') }}"
                    name="funding_source_id"
                    :required="true"
                    :options="$funding_sources ?? ''"
                    placeholder="-- {{ __('lang.funding_source') }} --"
                    value="{{ $data->funding_source_id ?? '' }}"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.radio
                    label="{{ __('lang.ask_land_usage') }}"
                    name="land_usage"                    
                    group_classes="radio-group-row pt-2"
                    input_classes="create_new_project"
                    :options="['1' => 'Có', '0' => 'Không']"
                    :required="false"                    
                    value="{{ $data->land_usage ?? 0 }}"
                />
            </div>
        </div>
        {{-- Nhu cầu sử dụng và hình thức sử dụng --}}
        <div class="row my-3 {{!isset($data->land_usage) || $data->land_usage == 0 ? 'hidden' : ''}}"
            id="land_usage_form_type">
            <div class="col-lg-6 col-md-6">
                <x-form.textarea
                    label="{{ __('lang.land_usage_form') }}"
                    name="land_usage_form"
                    textarea_classes="auto-resize"
                    value="{{ $data->land_usage_form ?? '' }}"
                    rows="2"
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.select
                    label="{{ __('lang.land_usage_type') }}"
                    name="land_usage_type"
                    :required="false"
                    :options="$land_types"
                    placeholder="-- {{ __('lang.land_usage_type') }} --"
                    value="{{ $data->land_usage_type ?? '' }}"
                />
            </div>
        </div>
        
        <div class="row">
            {{-- Thông tin công nghệ --}}
            <div class="col-lg-6 col-md-6">
                <x-form.textarea
                    label="{{ __('lang.technology_info') }}"
                    name="technology_info"
                    textarea_classes="auto-resize"
                    value="{{ $data->technology_info ?? '' }}"
                    rows="2"
                />
            </div>
            {{-- Đề xuất ưu đãi, hỗ trợ đầu tư --}}
            <div class="col-lg-6 col-md-6">
                <x-form.textarea
                    label="{{ __('lang.investment_incentives') }}"
                    name="investment_incentives"
                    textarea_classes="auto-resize"
                    value="{{ $data->investment_incentives ?? '' }}"
                    rows="2"
                />
            </div>
        </div>
        <div class="row">
            {{-- Đề xuất ưu đãi, hỗ trợ đầu tư --}}
            <div class="col-lg-12 col-md-12">
                <x-form.textarea
                    label="{{ __('lang.notes') }}"
                    name="notes"
                    textarea_classes="auto-resize"
                    value="{{ $data->notes ?? '' }}"
                    rows="2"
                />
            </div>
        </div>
        {{-- Tiến độ thực hiện dự án  --}}
        <div class="section-title mt-3 mb-0">
            {{ __('lang.project_progress') }}
        </div>
        <hr>
        @include('pm::components.project_progress')
        <hr>
        <div class="section-title mt-3 mb-0">
            {{ __('lang.legal_documents') }}
        </div>
        @include('pm::components.project_files')
    </div>
</div>
<script>
$(document).on('change', 'input[name="land_usage"]', function () {
    const value = $(this).val(); // Lấy giá trị 1 hoặc 0
    const id = $(this).attr('id'); // Lấy id (land_usage_1 hoặc land_usage_0)
    if (value === '1') {
        document.getElementById('land_usage_form_type').classList.remove('hidden');
    } else if(value === '0') {
        document.getElementById('land_usage_form_type').classList.add('hidden');
    }
});
</script>
