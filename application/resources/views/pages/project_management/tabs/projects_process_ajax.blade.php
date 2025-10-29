@if (isset($data['project_schedules']) && count($data['project_schedules']) > 0)
    @foreach ($data['project_schedules'] as $item)
        <tr id="team_{{ $item->id }}">
            <td class="ps_col_title py-2">
                <span class="ajax_content"> {{ $item->title ?? '' }} </span>
            </td>

            <td class="ps_col_from_date py-2">
                <span class="ajax_content"> {{ $item->from_date ? convert_datetime($item->from_date, 'd/m/Y') : '' }}</span>
            </td>

            <td class="ps_col_to_date py-2">
                <span class="ajax_content"> {{ $item->to_date ? convert_datetime($item->to_date, 'd/m/Y') : '' }}</span>
            </td>

            <td class="ps_col_content py-2">
                <span class="ajax_content"> {{ $item->content ?? '' }} </span>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="4">
            <span> {{ __('lang.data_empty') }}</span>
        </td>
    </tr>
@endif



<style>
    /* .ajax_content {
        font-size:14px;
    } */
</style>
