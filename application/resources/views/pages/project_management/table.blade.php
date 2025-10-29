@php
    $headers = [
        'project_name' => ['label' => cleanLang(__('lang.project_name'))],
        'project_code' => ['label' => cleanLang(__('lang.project_code'))],
        'project_owner_name' => ['label' => cleanLang(__('lang.project_owner_name'))],
        'irc_certificate_number' => ['label' => cleanLang(__('lang.irc_certificate_number'))],
        'irc_issue_date' => ['label' => cleanLang(__('lang.irc_issue_date'))],
        'project_location' => ['label' => cleanLang(__('lang.project_location'))],
        'project_objectives' => ['label' => cleanLang(__('lang.project_objectives'))],
        'project_size' => ['label' => cleanLang(__('lang.project_size'))],
        'funding_source_id' => ['label' => cleanLang(__('lang.funding_source_id'))],
        'pm_start_date' => ['label' => cleanLang(__('lang.pm_start_date'))],
        'pm_end_date' => ['label' => cleanLang(__('lang.pm_end_date'))],
        // 'action' => ['label' => cleanLang(__('lang.action'))],
        '__empty' => [],
    ];
@endphp
<div
    class="card"
    id="pm-table-wrapper"
    id="pm-table-wrapper"
>
    <div class="card-body">
        <div class="table-responsive list-table-wrapper">
            @if (!$data->isEmpty())
                <table
                    id="team-list-table"
                    class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                    data-page-size="10"
                >
                    <x-table.thead :headers="$headers" :dontSort="['index']" />              
                    <tbody id="pm-td-container">
                        <!--ajax content here-->
                        @include('pm::ajax')
                        <!--ajax content here-->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="20">
                                <!--load more button-->
                                @include('misc.load-more-button')
                                <!--load more button-->
                            </td>
                        </tr>
                    </tfoot>
                </table>
            @else
                <!--nothing found-->
                @include('notifications.no-results-found')
                <!--nothing found-->
            @endif
        </div>
    </div>
</div>
