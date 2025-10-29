@props([
  'headers' => [
    // column => [
    //  label => string
    //]
    //
    //
    //
    //
  ],
])

<table id="bid_package_table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
  <x-table.thead :headers="$headers" />
  <tbody id="team-td-container">
    {!! $slot !!}
  </tbody>
  <tfoot>
    <tr>
      <td colspan="20">
        @include('misc.load-more-button')
      </td>
    </tr>
  </tfoot>
</table>
