@php
    $headers = [
        'unit_name' => ['label' => cleanLang(__('lang.unit_name'))],
        'unit_code' => ['label' => cleanLang(__('lang.unit_code'))],
        'unit_address' => ['label' => cleanLang(__('lang.unit_address'))],
        'account_name' => ['label' => cleanLang(__('lang.account_name'))],
        'account_number' => ['label' => cleanLang(__('lang.account_number'))],
        'account_type' => ['label' => cleanLang(__('lang.account_type'))],
        'currency_type' => ['label' => cleanLang(__('lang.currency_type'))],
        'account_open_date' => ['label' => cleanLang(__('lang.account_open_date'))],
        'bank_name' => ['label' => cleanLang(__('lang.bank_name'))],
        'bank_branch' => ['label' => cleanLang(__('lang.bank_branch'))],
        'bank_branch_address' => ['label' => cleanLang(__('lang.bank_branch_address'))],
        'representative_name' => ['label' => cleanLang(__('lang.representative_name'))],
        'representative_position' => ['label' => cleanLang(__('lang.representative_position'))],
        'representative_id_number' => ['label' => cleanLang(__('lang.representative_id_number'))],
        'representative_id_issue_date' => ['label' => cleanLang(__('lang.representative_id_issue_date'))],
        'representative_id_issue_place' => ['label' => cleanLang(__('lang.representative_id_issue_place'))],
        'authorized_name' => ['label' => cleanLang(__('lang.authorized_name'))],
        'authorized_position' => ['label' => cleanLang(__('lang.authorized_position'))],
        'authorized_id_number' => ['label' => cleanLang(__('lang.authorized_id_number'))],
        'authorized_id_issue_date' => ['label' => cleanLang(__('lang.authorized_id_issue_date'))],
        'authorized_id_issue_place' => ['label' => cleanLang(__('lang.authorized_id_issue_place'))],
        'contact_phone' => ['label' => cleanLang(__('lang.contact_phone'))],
        'contact_email' => ['label' => cleanLang(__('lang.contact_email'))],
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
                    <x-table.thead :headers="$headers" :dontSort="['index']" />      
                    <tbody id="team-td-container">
                        @include('bt::ajax')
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
