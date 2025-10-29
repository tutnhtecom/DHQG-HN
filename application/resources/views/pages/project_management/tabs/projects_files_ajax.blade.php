@foreach ($data['project_files'] as $key => $item)
    <tr id="team_{{ $item->id ?? ''}}">        
        <td class="ps_col_title py-2 text-center">
           <span class="ajax_content"> {{ $key ?? '1' }} </span>
        </td>
        <td class="ps_col_from_date py-2">
           <a href="{{ $item->file_name ?? '' }}" target="_blank">
                <span class="ajax_content"> {{ $item->file_name ?? '' }} </span>
           </a>           
        </td>
    </tr>
@endforeach
<style>
    /* .ajax_content {
        font-size:14px;
    } */
</style>
