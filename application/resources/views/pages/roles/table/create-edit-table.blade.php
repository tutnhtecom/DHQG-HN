@php
    $headers = [
        'resource' => ['label' => cleanLang(__('lang.role_name'))],
        'role_type' => ['label' => cleanLang(__('lang.role_type'))],
        'global' => ['label' => cleanLang(__('lang.global'))],
    ];
    $role_projects = [
        '0' => cleanLang(__('lang.none') . ' ' . __('lang.permissions')),
        '1' => cleanLang(__('lang.view') . ' ' . __('lang.list')),
        '2' => cleanLang(__('lang.add')),
        '3' => cleanLang(__('lang.edit')),
        '4' => cleanLang(__('lang.delete')),
        '5' => cleanLang(__('lang.view')) . ' + ' . cleanLang(__('lang.add')),
        '6' => cleanLang(__('lang.view')) . ' + ' . cleanLang(__('lang.edit')),
        '7' => cleanLang(__('lang.view')) . ' + ' . cleanLang(__('lang.delete')),
        '8' => cleanLang(__('lang.view')) . ' + ' . cleanLang(__('lang.add')) . ' + ' . cleanLang(__('lang.edit')),
        '9' =>
            cleanLang(__('lang.view') . ' ' . __('lang.list')) .
            ' + ' .
            cleanLang(__('lang.add')) .
            ' + ' .
            cleanLang(__('lang.edit')) .
            ' + ' .
            cleanLang(__('lang.delete')),
    ];
    $roles_name = [
        cleanLang(__('lang.sm_list_account')),
    ];
@endphp

<table
    id      = "team-list-table"
    class   = "table m-t-0 m-b-0 table-hover no-wrap contact-list"
    data-page-size = "10"
>
    <x-table.thead
        :headers="$headers"
        :dontSort="['index']"
        class="text-center"
    />
    <tbody>
        @foreach ($roles_name as $value)
            <tr>
                <td width="35%">{{ $value }}</td>
                <td>
                    <div class = "form-group row m-0">
                        <div class = "col-12 text-center">
                            <x-form.select
                                name="role_projects"
                                :required="true"
                                :options="$role_projects"
                            />
                        </div>
                    </div>
                </td>
                <td>
                    <div class = "form-group form-group-checkbox row m-0 w-98">
                        <div class = "col-12 text-center p-t-5">
                            <input
                                type  = "checkbox"
                                id = "role_projects_scope"
                                name = "role_projects_scope"
                                class = "filled-in chk-col-light-blue"
                                {{ runtimePrechecked($role->role_projects_scope ?? '') }}
                            >
                            <label for = "role_projects_scope"></label>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
