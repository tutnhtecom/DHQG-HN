@php
    $headers = [
        '__empty' => [],
        'name' => ['label' => cleanLang(__('lang.name'))],        
        'email' => ['label' => cleanLang(__('lang.email'))],
        'phone' => ['label' => cleanLang(__('lang.phone'))],
        'position' => ['label' => cleanLang(__('lang.position'))],
        'created_at' => ['label' => cleanLang(__('lang.created_at'))],
        '__empty' => [],
    ];
@endphp
<div class="table-responsive list-table-wrapper">
    {{-- @if (@count($contacts ?? []) > 0) --}}
    @if (!$contacts->isEmpty())
        <table
            id="contacts-list-table"
            class="table m-t-0 m-b-0 table-hover no-wrap contact-list"
            data-page-size="10"
        >
            <x-table.thead
                :headers="$headers"
                :dontSort="['index']"
            />
            <tbody id="contacts-td-container">
                {{-- @include('pages.contacts.components.table.ajax') --}}
                @include('us::components.table.ajax')
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="20">
                        @include('misc.load-more-button')
                    </td>
                </tr>
            </tfoot>
        </table>
    @else
        @include('notifications.no-results-found')
    @endif     
</div>
