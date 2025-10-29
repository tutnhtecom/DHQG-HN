@foreach ($data as $index => $item)
  <tr id="bid_row_{{ $item->id }}">
    <td data-key="td_bid_index">
      {{ $index + 1 }}
    </td>
    <td data-key="td_bid_name">
      {{ $item->name }}
    </td>
    <td data-key="td_bid_code">
      {{ $item->code }}
    </td>
    <td data-key="td_bid_e_tbmt">
      {{ $item->e_tbmt }}
    </td>
    <td data-key="td_bid_project">
      {{ $item->project }}
    </td>
    <td data-key="td_bid_price">
      {{ formatMoney($item->price) }}
    </td>
    <td data-key="td_bid_start_date">
      {{ convert_datetime($item->start_date, 'd-m-Y', 'Y-m-d H:i:s') }}
    </td>
    <td data-key="td_bid_end_date">
      {{ convert_datetime($item->end_date, 'd-m-Y', 'Y-m-d H:i:s') }}
    </td>
    <td>
      <div class="flex-center gap-2">
        <x-button
          variant="info"
          modalTitle="Cập nhật thông tin gói thầu"
          url="{{ route('bid.edit', $item->id) }}"
          actionUrl="{!! buildUrlWithSelectQuery(
              bid_query_keys(),
              route('bid.update', $item->id),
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
              route('bid.destroy', $item->id),
          ) !!}"
        >
          <i class="ti-close"></i>
        </x-button>
      </div>
    </td>
  </tr>
@endforeach
