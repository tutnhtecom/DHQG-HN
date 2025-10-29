<div class = "row">
    <div class = "col-lg-12 m-2">
        <x-form.input            
            label="{{ __('lang.role_name') }}"
            name="role_name"
            :required="true"
            placeholder="{{ __('lang.role_name') }}"
            value="{{ $data->start_date ?? '' }}"
        />

        <div class = "table-responsive my-4">           
            @include('ro::table.create-edit-table')
        </div>

        <!--[modules] permissions-->
        @if (config('response.mode') == 'edit')
            <div class = "row m-t-30">
                <div class = "col-12">
                    <div class = "modal-selector m-l-0 m-r-10">
                        <h4>@lang('lang.modules')</h4>
                        <div class = "table-responsive">
                            <table class = "table table-bordered w-99">
                                @foreach ($modules as $index => $module)
                                    <tr>
                                        <td>{{ $module['module_alias'] }}</td>
                                        <td class = "w-px-250">
                                            <input
                                                type  = "hidden"
                                                name = "modules[{{ $index }}][module_name]"
                                                value = "{{ $module['module_name'] }}"
                                            >
                                            <input
                                                type  = "hidden"
                                                name = "modules[{{ $index }}][module_alias]"
                                                value = "{{ $module['module_alias'] }}"
                                            >
                                            <select
                                                class            = "select2-basic form-control form-control-sm select2-preselected"
                                                name             = "modules[{{ $index }}][module_permission]"
                                                data-preselected = "{{ $module['module_permission'] ?? '' }}"
                                            >
                                                <option></option>
                                                <option value = "none">@lang('lang.none')</option>
                                                <option value = "view">@lang('lang.view')</option>
                                                <option value = "manage">@lang('lang.manage')</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!--[modules] permissions-->
        @if (config('response.mode') == 'create')
            <div class = "alert alert-info">
                @lang('lang.permission_for_modules_info')
            </div>
        @endif
    </div>
