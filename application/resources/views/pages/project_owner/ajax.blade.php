@foreach ($data as $item) 
<!--each row-->
<tr id="team_{{ $item->id }}">
    <td class="team_col_investor_name">
        {{ runtimeCheckBlank($item->investor_name) }}
    </td>
    <td class="team_col_investor_type">       
        {{ renderProjectOwnerText($item->investor_type) }}
    </td>

    <td class="team_col_business_code">
        {{ runtimeCheckBlank($item->business_code) }}
    </td>

    <td class="team_col_head_office_address">
        {{ runtimeCheckBlank($item->head_office_address) }}
    </td>

    <td class="team_col_contact_phone">
        {{ runtimeCheckBlank($item->contact_phone) }}
    </td>

    <td class="team_col_contact_email">
        {{ runtimeCheckBlank($item->contact_email) }}
    </td>

    <td class="team_col_legal_documents">        
        {{ runtimeCheckBlank($item->legal_documents) }}
    </td>

    <td class="team_col_equity_capital">
        {{ runtimeCheckBlank($item->equity_capital) }}
    </td>

    <td class="team_col_capital_mobilization_plan">
        {{ runtimeCheckBlank($item->capital_mobilization_plan) }}
    </td>

    <td class="team_col_financial_documents">
        {{ runtimeCheckBlank($item->financial_documents) }}
    </td>

    <td class="team_col_similar_projects_count">
        {{ runtimeCheckBlank($item->similar_projects_count) }}
    </td>

    <td class="team_col_experience_description">
        {{ runtimeCheckBlank($item->experience_description) }}
    </td>

    <td class="team_col_experience_documents">
        {{ runtimeCheckBlank($item->experience_documents) }}
    </td>

    {{-- @if (config('visibility.action_super_user')) --}}
    @if (auth()->user()->is_admin)
    <td class="team_col_action text-center">
        <!--action buttons-->
        <span class="list-table-action dropdown font-size-inherit">
            <!--delete-->
            @if (runtimeTeamPermissionDelete($item))
            <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                data-confirm-title="{{ cleanLang(__('lang.delete_project_owner')) }}"
                data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                data-url="{{ url('/') }}/project-owner/{{ $item->id ?? '' }}">
                <i class="sl-icon-trash"></i>
            </button>
            @else
            <!--optionally show disabled button?-->
            <span
                class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                data-toggle="tooltip" title="{{ cleanLang(__('lang.actions_not_available')) }}"><i
                    class="sl-icon-trash"></i></span>
            @endif
            <!--delete-->
            <!--edit-->
            @if (runtimeTeamPermissionEdit($item))
            <button type="button" title="{{ cleanLang(__('lang.edit')) }}"
                class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                data-toggle="modal" data-target="#commonModal"
                data-url="{{ urlResource('/project-owner/' . $item->id . '/edit') }}"
                data-loading-target="commonModalBody"
                data-modal-title="{{ cleanLang(__('lang.edit_bank_treasury')) }}"
                data-action-url="{{ urlResource('/project-owner/' . $item->id) }}" data-action-method="PUT"
                data-action-ajax-class="" data-action-ajax-loading-target="team-td-container">
                <i class="sl-icon-note"></i>
            </button>
            @else
            <!--optionally show disabled button?-->
            <span
                class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                data-toggle="tooltip" title="{{ cleanLang(__('lang.actions_not_available')) }}"><i
                    class="sl-icon-note"></i></span>
            @endif
            <!--edit-->
            <!--action buttons-->
    </td>
    @endif
</tr>
@endforeach
<!--each row-->
