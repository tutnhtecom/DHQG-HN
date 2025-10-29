@php
    $headers = [
        'unit_name' => ['label' => cleanLang(__('lang.unit_name'))],
        'unit_code' => ['label' => cleanLang(__('lang.unit_code'))],
        'parent_agency' => ['label' => cleanLang(__('lang.parent_agency'))],
        'contact_address' => ['label' => cleanLang(__('lang.contact_address'))],
        'phone' => ['label' => cleanLang(__('lang.phone'))],
        'email' => ['label' => cleanLang(__('lang.email'))],
        'account_name' => ['label' => cleanLang(__('lang.account_name'))],
        'account_number' => ['label' => cleanLang(__('lang.account_number'))],
        'account_type' => ['label' => cleanLang(__('lang.account_type'))],
        'currency_type' => ['label' => cleanLang(__('lang.currency_type'))],
        'account_opened_at' => ['label' => cleanLang(__('lang.account_opened_at'))],
        'treasury_name' => ['label' => cleanLang(__('lang.treasury_name'))],
        'treasury_code' => ['label' => cleanLang(__('lang.treasury_code'))],
        'treasury_address' => ['label' => cleanLang(__('lang.treasury_address'))],
        'legal_representative_name' => ['label' => cleanLang(__('lang.legal_representative_name'))],
        'legal_representative_position' => ['label' => cleanLang(__('lang.legal_representative_position'))],
        'legal_representative_id' => ['label' => cleanLang(__('lang.legal_representative_id'))],
        'legal_representative_issued_date' => ['label' => cleanLang(__('lang.legal_representative_issued_date'))],
        'legal_representative_issued_place' => ['label' => cleanLang(__('lang.legal_representative_issued_place'))],
        'authorized_person_name' => ['label' => cleanLang(__('lang.authorized_person_name'))],
        'authorized_person_position' => ['label' => cleanLang(__('lang.authorized_person_position'))],
        'authorized_person_id' => ['label' => cleanLang(__('lang.authorized_person_id'))],
        'authorized_person_issued_date' => ['label' => cleanLang(__('lang.authorized_person_issued_date'))],
        'authorized_person_issued_place' => ['label' => cleanLang(__('lang.authorized_person_issued_place'))],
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
                    <x-table.thead
                        :headers="$headers"
                        :dontSort="['index']"
                    />
                    <tbody id="team-td-container">
                        <!--ajax content here-->
                        @include('pages.state_treasury.components.table.ajax')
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
