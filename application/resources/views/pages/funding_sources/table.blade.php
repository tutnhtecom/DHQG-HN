@php
    $headers = [
        'funding_name' => ['label' => cleanLang(__('lang.funding_name'))],
        'funding_code' => ['label' => cleanLang(__('lang.funding_code'))],
        'funding_types' => ['label' => cleanLang(__('lang.funding_types'))],
        'funding_plan_year' => ['label' => cleanLang(__('lang.funding_plan_year'))],
        'funding_decision_number' => ['label' => cleanLang(__('lang.funding_decision_number'))],
        'funding_decision_date' => ['label' => cleanLang(__('lang.funding_decision_date'))],
        'funding_issuing_authority' => ['label' => cleanLang(__('lang.funding_issuing_authority'))],
        'funding_decision_file' => ['label' => cleanLang(__('lang.funding_decision_file'))],
        'funding_total_allocated_amount' => ['label' => cleanLang(__('lang.funding_total_allocated_amount'))],
        'funding_status' => ['label' => cleanLang(__('lang.funding_status'))],
        'funding_disbursed_amount' => ['label' => cleanLang(__('lang.funding_disbursed_amount'))],
        'funding_remaining_amount' => ['label' => cleanLang(__('lang.funding_remaining_amount'))],
        'funding_purpose' => ['label' => cleanLang(__('lang.funding_purpose'))],
        'funding_management_unit' => ['label' => cleanLang(__('lang.funding_management_unit'))],
        'funding_notes' => ['label' => cleanLang(__('lang.funding_notes'))],
        'action' => ['label' => cleanLang(__('lang.action'))],
        '__empty' => [],
    ];
@endphp
<div
    class="card"
    id="team-table-wrapper"
    id="team-table-wrapper"
>
    <div class="card-body">
        <div class="table-responsive list-table-wrapper">
            @if (!$data->isEmpty())
                <table
                    id="team-list-table"
                    class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
                    data-page-size="10"
                >
                    <x-table.thead
                        :headers="$headers"
                        :dontSort="['index']"
                    />
                    <tbody id="team-td-container">
                        <!--ajax content here-->
                        @include('fs::ajax')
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
