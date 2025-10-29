@foreach ($data as $item)
    <!--each row-->
    <tr id="team_{{ $item->id }}">
        <td class="team_col_unit_name">
            {{ runtimeCheckBlank($item->unit_name) }}
        </td>
        <td class="team_col_unit_code">
            {{ runtimeCheckBlank($item->unit_code) }}
        </td>
        <td class="team_col_unit_address">
            {{ runtimeCheckBlank($item->unit_address) }}
        </td>
        <td class="team_col_account_name">
            {{ runtimeCheckBlank($item->account_name) }}
        </td>
        <td class="team_col_account_number">
            {{ runtimeCheckBlank($item->account_number) }}
        </td>
        <td class="team_col_account_type">            
            {{ renderBankTreasuryText($item->account_type, 'account_type') }}
        </td>
        <td class="team_col_currency_type">            
            {{ renderBankTreasuryText($item->currency_type, 'currency_type') }}
        </td>
        <td class="team_col_account_open_date">
            {{ convert_datetime($item->account_open_date, 'd/m/Y');}}             
        </td>
        <td class="team_col_bank_name">
            {{ runtimeCheckBlank($item->bank_name) }}
        </td>
        <td class="team_col_bank_branch">
            {{ runtimeCheckBlank($item->bank_branch) }}
        </td>
        <td class="team_col_bank_branch_address">
            {{ runtimeCheckBlank($item->bank_branch_address) }}
        </td>
        <td class="team_col_representative_name">
            {{ runtimeCheckBlank($item->representative_name) }}
        </td>
        <td class="team_col_representative_position">
            {{ runtimeCheckBlank($item->representative_position) }}
        </td>
        <td class="team_col_representative_id_number">
            {{ runtimeCheckBlank($item->representative_id_number) }}
        </td>
        <td class="team_col_representative_id_issue_date">
            {{ convert_datetime($item->representative_id_issue_date, 'd/m/Y');}}            
        </td>
        <td class="team_col_representative_id_issue_place">
            {{ runtimeCheckBlank($item->representative_id_issue_place) }}
        </td>
        <td class="team_col_authorized_name">
            {{ runtimeCheckBlank($item->authorized_name) }}
        </td>
        <td class="team_col_authorized_position">
            {{ runtimeCheckBlank($item->authorized_position) }}
        </td>
        <td class="team_col_authorized_id_number">
            {{ runtimeCheckBlank($item->authorized_id_number) }}
        </td>
        <td class="team_col_authorized_id_issue_date">
            {{ convert_datetime($item->authorized_id_issue_date, 'd/m/Y') ; }}            
        </td>
        <td class="team_col_authorized_id_issue_place">
            {{ runtimeCheckBlank($item->authorized_id_issue_place) }}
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
                            data-confirm-title="{{ cleanLang(__('lang.delete_bank_treasury')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                            data-url="{{ url('/') }}/bank-treasury/{{ $item->id ?? '' }}">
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
                            data-url="{{ urlResource('/bank-treasury/' . $item->id . '/edit') }}"
                            data-loading-target="commonModalBody"
                            data-modal-title="{{ cleanLang(__('lang.edit_bank_treasury')) }}"
                            data-action-url="{{ urlResource('/bank-treasury/' . $item->id) }}" data-action-method="PUT"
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
