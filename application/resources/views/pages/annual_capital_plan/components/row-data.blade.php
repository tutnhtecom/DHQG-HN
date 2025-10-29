@foreach ($data as $index => $item)
    <tr id="bid_row_{{ $item->id }}">
        <td data-key="td_bid_index">
            {{ $index + 1 }}
        </td>
        <td data-key="td_pip_agency_name">{{ $item->agency_name }}</td>
        <td data-key="td_pip_agency_code">{{ $item->agency_code }}</td>
        <td data-key="td_pip_agency_address">{{ $item->agency_address }}</td>
        <td data-key="td_pip_creator_name">{{ $item->creator_name }}</td>
        <td data-key="td_pip_creator_position">{{ $item->creator_position }}</td>
        <td data-key="td_pip_contact_phone">{{ $item->contact_phone }}</td>
        <td data-key="td_pip_contact_email">{{ $item->contact_email }}</td>
        <td data-key="td_pip_plan_year">{{ $item->plan_year }}</td>
        <td data-key="td_pip_plan_created_date">{{ $item->plan_created_date }}</td>
        <td>
            <div class="flex-center gap-2">
                <x-button
                    variant="info"
                    modalTitle="{{ cleanLang(__('lang.acp_register_annual_capital_plan_investment')) }}"
                    url="{{ route('registration-of-annual-capital-plan.edit', $item->id) }}"
                    actionUrl="{!! buildUrlWithSelectQuery(
                      bid_query_keys(),
                      route('registration-of-annual-capital-plan.update', $item->id),
                  ) !!}"
                >
                <i class="ti-pencil-alt"></i>
                </x-button>
                <x-button
                    variant="danger"
                    title="{{ cleanLang(__('lang.delete')) }}"
                    classes="data-toggle-action-tooltip confirm-action-danger"
                    data-confirm-title="{{ cleanLang(__('lang.delete_item')) }}"
                    data-confirm-text="{{ cleanLang(__('lang.are_you_sure')) }}"
                    data-ajax-type="DELETE"
                    data-url="{!! buildUrlWithSelectQuery(
                      bid_query_keys(),
                      route('registration-of-annual-capital-plan.destroy', $item->id),
                     ) !!}"
                >
                <i class="ti-close"></i>
                </x-button>
            </div>
        </td>
    </tr>
@endforeach
