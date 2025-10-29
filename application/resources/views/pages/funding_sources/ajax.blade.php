@foreach ($data as $item)    
    <!--each row-->
    <tr id="team_{{ $item->id ?? '1'}}">
        <td class="team_col_name">
            {{ isset($item->name) ? runtimeCheckBlank($item->name) : '' }}
        </td>
        <td class="team_col_code">
            {{ isset($item->code) ? runtimeCheckBlank($item->code) : '' }}
        </td>
        <td class="team_col_types">
            {{ isset($item->types) ? renderText($item->types, 'funding_captial_source') : '' }}
        </td>
        <td class="team_col_plan_year text-center">
            {{ isset($item->plan_year) ? runtimeCheckBlank($item->plan_year) : '2025' }}
        </td>

        <td class="team_col_decision_number">
            {{ isset($item->decision_number) ? runtimeCheckBlank($item->decision_number) : '' }}
        </td>

        <td class="team_col_decision_date">
            {{ isset($item->decision_date) ? convert_datetime($item->decision_date, 'd/m/Y') : '' }}
        </td>
        
        <td class="team_col_issuing_authority">
            {{ isset($item->issuing_authority) ? runtimeCheckBlank($item->issuing_authority) : '' }}
        </td>

        <td class="team_col_decision_file">
            {{ isset($item->decision_file) ? runtimeCheckBlank($item->decision_file) : '' }}
        </td>

        <td class="team_col_total_allocated_amount text-right">            
            {{ isset($item->total_allocated_amount) ? renderCurrencyText($item->total_allocated_amount) : '' }}            
        </td>

        <td class="team_col_status">
            {{ isset($item->status) ? renderText($item->status, 'funding_status') : 'dang_cho_giai_ngan' }}
        </td>

        <td class="team_col_disbursed_amount text-right">
             {{ isset($item->disbursed_amount) ? renderCurrencyText($item->disbursed_amount) : 0 }}            
        </td>

        <td class="team_col_remaining_amount">
            {{ isset($item->remaining_amount) ? renderCurrencyText($item->remaining_amount) : 0 }}
        </td>

        <td class="team_col_purpose">
            {{ isset($item->purpose) ? runtimeCheckBlank($item->purpose) : '' }}
        </td>

        <td class="team_col_management_unit">
            {{ isset($item->management_unit) ? runtimeCheckBlank($item->management_unit) : '' }}
        </td>

        <td class="team_col_notes">
            {{ isset($item->notes) ? runtimeCheckBlank($item->notes) : '' }}
        </td>
        
        {{-- @if (config('visibility.action_super_user')) --}}
        @if (auth()->user()->is_admin)            
            <td class="team_col_action">
                <!--action buttons-->
                <span class="list-table-action dropdown font-size-inherit">
                    <!--delete-->
                    @if (auth()->user()->is_admin && isset($item->id))
                        <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                            class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                            data-confirm-title="{{ cleanLang(__('lang.delete_funding_sources')) }}"
                            data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}" data-ajax-type="DELETE"
                            data-url="{{ url('/') }}/funding-source/{{ $item->id ?? '' }}">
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
                    @if (auth()->user()->is_admin && isset($item->id))
                        <button type="button" title="{{ cleanLang(__('lang.edit')) }}"
                            class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                            data-toggle="modal" data-target="#commonModal"
                            data-url="{{ urlResource('/funding-source/' . $item->id . '/edit') }}"
                            data-loading-target="commonModalBody"
                            data-modal-title="{{ cleanLang(__('lang.edit_funding_sources')) }}"
                            data-action-url="{{ urlResource('/funding-source/' . $item->id) }}"
                            data-action-method="PUT" data-action-ajax-class=""
                            data-action-ajax-loading-target="team-td-container">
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
