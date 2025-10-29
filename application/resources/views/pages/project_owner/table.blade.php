@php
  $headers = [
    'investor_name' => ['label' => cleanLang(__('lang.investor_name'))],
    'investor_type' => ['label' => cleanLang(__('lang.investor_type'))],
    'business_code' => ['label' => cleanLang(__('lang.business_code'))],
    'head_office_address' => ['label' => cleanLang(__('lang.head_office_address'))],
    'contact_phone' => ['label' => cleanLang(__('lang.contact_phone'))],
    'contact_email' => ['label' => cleanLang(__('lang.contact_email'))],
    'legal_documents' => ['label' => cleanLang(__('lang.legal_documents'))],
    'equity_capital' => ['label' => cleanLang(__('lang.equity_capital'))],
    'capital_mobilization_plan' => ['label' => cleanLang(__('lang.capital_mobilization_plan'))],
    'financial_documents' => ['label' => cleanLang(__('lang.financial_documents'))],
    'similar_projects_count' => ['label' => cleanLang(__('lang.similar_projects_count'))],
    'experience_description' => ['label' => cleanLang(__('lang.experience_description'))],
    'experience_documents' => ['label' => cleanLang(__('lang.experience_documents'))],    
    '__empty'    => [],
  ];
@endphp
<div class="card" id="team-table-wrapper" id="team-table-wrapper">
    <div class="card-body">
        <div class="table-responsive list-table-wrapper">
            @if (!$data->isEmpty())
                <table id="team-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
                    <x-table.thead :headers="$headers" :dontSort="['index']" />         
                    <tbody id="team-td-container">
                        <!--ajax content here-->                    
                        @include('po::ajax')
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
            @include('po::ajax')
            <!--nothing found-->
            @endif
        </div>
    </div>
</div>
