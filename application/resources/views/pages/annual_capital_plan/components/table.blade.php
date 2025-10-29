{{--<div class="card" id="public-investment-plan-table-wrapper" id="public-investment-plan-table-wrapper">--}}
{{--  <div class="card-body">--}}
{{--    <div class="table-responsive list-table-wrapper">--}}
{{--      @if (!$data->isEmpty())--}}
{{--        {!! json_encode($data) !!}--}}
{{--      @else--}}
{{--        @include('notifications.no-results-found')--}}
{{--      @endif--}}
{{--    </div>--}}
{{--  </div>--}}
{{--</div>--}}

@php
  $headers = [
    'index'      => ['label' => '#'],
    'agency_name'       => ['label' => 'Tên cơ quan đơn vị lập kế hoạch'],
    'agency_code'       => ['label' => 'Mã số đơn vị'],
    'agency_address'     => ['label' => 'Địa chỉ liên hệ'],
    'creator_name'    => ['label' => 'Người lập biểu'],
    'creator_position'      => ['label' => 'Chức vụ người lập biểu'],
    'contact_phone' => ['label' => 'Số điện thoại liên hệ'],
    'contact_email'   => ['label' => 'Email liên hệ'],
    'plan_year'   => ['label' => 'Năm kế hoạch'],
    'plan_created_date'   => ['label' => 'Ngày lập kế hoạch'],
    '__empty'    => [],
  ];
@endphp

@if ($data->isEmpty())
  @include('notifications.no-results-found')
@else
  <table id="pubic_investment_plan_package_table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
    <x-table.thead :headers="$headers" :dontSort="['index']" />
    <tbody id="team-td-container">
    @include('acp::components.row-data')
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
