@if (isset($data->project_schedules) && count($data->project_schedules) > 0)
    @foreach ($data->project_schedules as $key => $item)
        <div class="multi-row-form">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <x-form.input
                        label="{{ __('lang.pf_title') }}"
                        name="title[0]"
                        placeholder="{{ __('lang.pf_title') }}"
                        value="{{$item->title}}"
                    />
                </div>
                <div class="col-lg-6 col-md-6">
                    <x-form.input
                        type="date"
                        label="{{ __('lang.pf_from_date') }}"
                        name="from_date[0]"
                        :required="true"
                        placeholder="{{ __('lang.pf_from_date') }}"
                        value="{{ $item->from_date ?? '' }}"
                    />
                </div>
                <div class="col-lg-6 col-md-6">
                    <x-form.input
                        type="date"
                        label="{{ __('lang.pf_to_date') }}"
                        name="to_date[0]"
                        :required="true"
                        placeholder="{{ __('lang.pf_to_date') }}"
                        value="{{ $item->to_date ?? '' }}"
                    />
                </div>
                <div class="col-lg-12 col-md-12">
                    <x-form.textarea
                        label="{{ __('lang.pf_content') }}"
                        name="content[0]"
                        textarea_classes="auto-resize"
                        value="{{ $item->content ?? '' }}"
                        rows="2"
                    />
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="multi-row-form">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <x-form.input
                    label="{{ __('lang.pf_title') }}"
                    name="title[0]"
                    placeholder="{{ __('lang.pf_title') }}"
                    value=""
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    type="date"
                    label="{{ __('lang.pf_from_date') }}"
                    name="from_date[0]"
                    :required="true"
                    placeholder="{{ __('lang.pf_from_date') }}"
                    value=""
                />
            </div>
            <div class="col-lg-6 col-md-6">
                <x-form.input
                    type="date"
                    label="{{ __('lang.pf_to_date') }}"
                    name="to_date[0]"
                    :required="true"
                    placeholder="{{ __('lang.pf_to_date') }}"
                    value=""
                />
            </div>
            <div class="col-lg-12 col-md-12">
                <x-form.textarea
                    label="{{ __('lang.pf_content') }}"
                    name="content[0]"
                    textarea_classes="auto-resize"
                    value=""
                    rows="2"
                />
            </div>
        </div>
    </div>
@endif
