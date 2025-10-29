@foreach ($data as $item)
    @if (isset($item->id))
        <tr id="team_{{ $item->id ?? '1' }}">
            <!-- Project Name -->
            <td class="pm_col_project_name">
                <a
                    title="{{ cleanLang(__('lang.details')) }}"
                    style="font-weight:bold"
                    class="data-toggle-action-tooltip pm-details js-ajax-ux-request"
                    data-toggle="modal"
                    data-target="#commonModal"
                    data-url="{{ urlResource('/project-management/details/' . $item->id . '?type=details') }}"
                    data-loading-target="commonModalBody"
                    data-modal-title="{{ cleanLang(__('lang.details')) . ' ' . $item->project_name ?? '' }}"
                    data-action-url="{{ urlResource('/project-management/' . $item->id) }}"
                    data-action-method="GET"
                    data-action-ajax-class=""
                    data-action-ajax-loading-target="team-td-container"
                >
                    {{ $item->project_name ?? '' }}
                </a>

            </td>

            <!-- Project Code -->
            <td class="pm_col_project_code text-center">
                {{ $item->project_code ?? '' }}
            </td>

            <!-- Project Owner ID -->
            <td class="pm_col_project_owner_id">
                {{ $item->project_owner->investor_name ?? '' }}
            </td>

            <!-- IRC Certificate Number -->
            <td class="pm_col_irc_certificate_number text-center">
                {{ $item->irc_certificate_number ?? '' }}
            </td>

            <!-- IRC Issue Date -->
            <td class="pm_col_irc_issue_date text-center">
                {{ $item->irc_issue_date ? convert_datetime($item->irc_issue_date, 'd/m/Y') : '' }}
            </td>

            <!-- Project Location -->
            <td class="pm_col_project_location">
                {{ $item->project_location ?? '' }}
            </td>

            <!-- Project Objectives -->
            <td class="pm_col_project_objectives">
                <span
                    class="text-truncate-multiline"
                    title=" {{ $item->project_objectives ?? '' }}"
                >
                    {{ $item->project_objectives ?? '' }}
                </span>
            </td>

            <!-- Project Size -->
            <td class="pm_col_project_size">
                {{ $item->project_size ?? '' }}
            </td>

            <!-- Funding Source ID -->
            <td class="pm_col_funding_source_id">
                {{ $item->funding_sources->name ?? '' }}
            </td>

            <!-- Start Date -->
            <td class="pm_col_start_date text-center">
                {{ $item->start_date ? convert_datetime($item->start_date, 'd/m/Y') : '' }}
            </td>

            <!-- End Date -->
            <td class="pm_col_end_date text-center">
                {{ $item->end_date ? convert_datetime($item->end_date, 'd/m/Y') : '' }}
            </td>
            {{-- @if (config('visibility.action_super_user')) --}}
            @if (auth()->user()->is_admin)
                <td class="team_col_action text-center">
                    <!--action buttons-->
                    <span class="list-table-action dropdown font-size-inherit">
                        <!--delete-->
                        @if (runtimeTeamPermissionDelete($item))
                            <button
                                type="button"
                                title="{{ cleanLang(__('lang.delete')) }}"
                                class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                                {{-- data-confirm-title="{{ cleanLang(__('lang.delete_project_management')) }}" --}}
                                data-confirm-title="{{ cleanLang(__('lang.delete')) . ' ' . $item->project_name ?? '' }}"
                                data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                                data-ajax-type="DELETE"
                                data-url="{{ url('/') }}/project-management/{{ $item->id ?? '' }}"
                            >
                                <i class="sl-icon-trash"></i>
                            </button>
                        @else
                            <!--optionally show disabled button?-->
                            <span
                                class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                                data-toggle="tooltip"
                                title="{{ cleanLang(__('lang.actions_not_available')) }}"
                            ><i class="sl-icon-trash"></i></span>
                        @endif
                        <!--delete-->
                        <!--edit-->
                        @if (runtimeTeamPermissionEdit($item))
                            <button
                                type="button"
                                title="{{ cleanLang(__('lang.edit')) }}"
                                class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-modal-button js-ajax-ux-request reset-target-modal-form"
                                data-toggle="modal"
                                data-target="#commonModal"
                                data-url="{{ urlResource('/project-management/' . $item->id . '/edit') }}"                            
                                data-loading-target="commonModalBody"
                                data-modal-title="{{ cleanLang(__('lang.edit_project_management')) }}"
                                data-action-url="{{ urlResource('/project-management/' . $item->id) }}"
                                data-action-method="PUT"
                                data-action-ajax-class=""
                                data-action-ajax-loading-target="team-td-container"
                            >
                                <i class="sl-icon-note"></i>
                            </button>
                        @else
                            <!--optionally show disabled button?-->
                            <span
                                class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                                data-toggle="tooltip"
                                title="{{ cleanLang(__('lang.actions_not_available')) }}"
                            ><i class="sl-icon-note"></i></span>
                        @endif
                        <!--edit-->
                        <!--action buttons-->
                </td>
            @endif
        </tr>        
    @endif
@endforeach

<!--each row-->
<style>
    .text-truncate-multiline {
        width: 300px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.5;
        word-break: break-word;
        /* Ngắt từ khi cần thiết */
    }
</style>
