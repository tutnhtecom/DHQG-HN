
@foreach ($data as $item)
    <!--each row-->
    <tr id="team_{{ $item->id }}">
        <td class="team_col_unit_name">
            {{ runtimeCheckBlank($item->unit_name) }}
        </td>
        <td class="team_col_unit_code">
            {{ runtimeCheckBlank($item->unit_code) }}
        </td>
        <td class="team_col_parent_agency">
            {{ runtimeCheckBlank($item->parent_agency) }}
        </td>
        <td class="team_col_contact_address">
            {{ runtimeCheckBlank($item->contact_address) }}
        </td>
        <td class="team_col_phone">
            {{ runtimeCheckBlank($item->phone) }}
        </td>
        <td class="team_col_email">
            {{ runtimeCheckBlank($item->email) }}
        </td>
        <td class="team_col_account_name">
            {{ runtimeCheckBlank($item->account_name) }}
        </td>
        <td class="team_col_account_number">
            {{ runtimeCheckBlank($item->account_number) }}
        </td>
        <td class="team_col_account_type">
            {{ renderTypeText($item->account_type, 'account_type') }}            
        </td>
        <td class="team_col_currency_type">
            {{ renderTypeText($item->currency_type, 'currency_type') }}            
        </td>
        <td class="team_col_account_opened_at">
            {{ convert_datetime($item->account_opened_at, 'd/m/Y');}}            
        </td>
        <td class="team_col_treasury_name">
            {{ runtimeCheckBlank($item->treasury_name) }}
        </td>
        <td class="team_col_treasury_code">
            {{ runtimeCheckBlank($item->treasury_code) }}
        </td>
        <td class="team_col_treasury_address">
            {{ runtimeCheckBlank($item->treasury_address) }}
        </td>
        <td class="team_col_legal_representative_name">
            {{ runtimeCheckBlank($item->legal_representative_name) }}
        </td>
        <td class="team_col_legal_representative_position">
            {{ runtimeCheckBlank($item->legal_representative_position) }}
        </td>
        <td class="team_col_legal_representative_id">
            {{ runtimeCheckBlank($item->legal_representative_id) }}
        </td>
        <td class="team_col_legal_representative_issued_date">            
            {{ convert_datetime($item->legal_representative_issued_date, 'd/m/Y');}}            
        </td>
        <td class="team_col_legal_representative_issued_place">
            {{ runtimeCheckBlank($item->legal_representative_issued_place) }}
        </td>
        <td class="team_col_authorized_person_name">
            {{ runtimeCheckBlank($item->authorized_person_name) }}
        </td>
        <td class="team_col_authorized_person_position">
            {{ runtimeCheckBlank($item->authorized_person_position) }}
        </td>
        <td class="team_col_authorized_person_id">
            {{ runtimeCheckBlank($item->authorized_person_id) }}
        </td>
        <td class="team_col_authorized_person_issued_date">
            {{ convert_datetime($item->authorized_person_issued_date, 'd/m/Y') ; }}
            
        </td>
        <td class="team_col_authorized_person_issued_place">
            {{ runtimeCheckBlank($item->authorized_person_issued_place) }}
        </td>
        <td class="team_col_contact_phone">
            {{ runtimeCheckBlank($item->contact_phone) }}
        </td>
        <td class="team_col_contact_email">
            {{ runtimeCheckBlank($item->contact_email) }}
        </td>


        {{-- @if (config('visibility.action_super_user')) --}}
        @if (auth()->user()->is_admin)
            <td class="team_col_action">
                <!--action buttons-->
                <span class="list-table-action dropdown font-size-inherit">
                    <!--delete-->
                    @if (runtimeTeamPermissionDelete($item))
                        <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                            class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                            data-confirm-title="{{ cleanLang(__('lang.delete_state_treasury')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                            data-url="{{ url('/') }}/state-treasury/{{ $item->id ?? '' }}">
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
                            data-url="{{ urlResource('/state-treasury/' . $item->id . '/edit') }}"
                            data-loading-target="commonModalBody"
                            data-modal-title="{{ cleanLang(__('lang.edit_state_treasury')) }}"
                            data-action-url="{{ urlResource('/state-treasury/' . $item->id) }}" data-action-method="PUT"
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
