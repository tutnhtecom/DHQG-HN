@if (!$roles)
    @include('notifications.no-results-found')
@else
    <table
        id="team-list-table"
        class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
        data-page-size="10"
    >
        <x-table.thead
            :headers="$headers"
            :dontSort="['index']"
            class="text-center"
        />
        <tbody id="ro-td-container">
            @include('ro::ajax')
        </tbody>
        <tfoot>
            <tr>
                <td colspan="20">
                    @include('misc.load-more-button')
                </td>
            </tr>
        </tfoot>
    </table>
@endif
