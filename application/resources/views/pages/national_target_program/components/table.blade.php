@php
  $headers = [
    'index'      => ['label' => '#'],
    'name'       => ['label' => 'Tên gói thầu'],
    'code'       => ['label' => 'Số hiệu gói thầu'],
    'e_tbmt'     => ['label' => 'Số E-TBMT'],
    'project'    => ['label' => 'Dự án'],
    'price'      => ['label' => 'Giá gói thầu'],
    'start_date' => ['label' => 'Bắt đầu'],
    'end_date'   => ['label' => 'Kết thúc'],
    '__empty'    => [],
  ];
@endphp

@if ($data->isEmpty())
  @include('notifications.no-results-found')
@else
  <table id="bid_package_table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
    <x-table.thead :headers="$headers" :dontSort="['index']" />
    <tbody id="team-td-container">
      @include('bid::components.row-data')
    </tbody>
    <tfoot>
      <tr>
        <td colspan="{{ count(array_keys($headers)) }}">
          @include('misc.load-more-button')
        </td>
      </tr>
    </tfoot>
  </table>
@endif
