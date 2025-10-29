@foreach($data as $item)
<tr id="team_{{ $item->id }}">
    {{-- Người tạo --}}
    <td>{{ $item->creator_name ?? '---' }}</td>

    {{-- Ngày tạo --}}
    <td>{{ isset($item->created_date) ? \Carbon\Carbon::parse($item->created_date)->format('d/m/Y') : '---' }}</td>

    {{-- Tên khoản mục --}}
    <td>{{ $item->item_name ?? '---' }}</td>

    {{-- Mã khoản mục --}}
    <td>{{ $item->item_code ?? '---' }}</td>

    {{-- Loại chi phí --}}
    <td>{{ $item->item_type ?? '---' }}</td>

    {{-- Dự án --}}
    <td>{{ $item->project_name ?? '---' }}</td>

    {{-- Cột: Loại đơn vị --}}
    <td>
        @if($item->execution_unit == 'investor')
        Nhà đầu tư
        @elseif($item->execution_unit == 'contractor')
        Nhà thầu
        @else
        ---
        @endif
    </td>

    {{-- Cột: Tên đơn vị --}}
    <td>
        @if($item->execution_unit == 'investor')
        {{ $item->investor_name ?? '---' }}
        @elseif($item->execution_unit == 'contractor')
        {{ $item->contractor_name ?? '---' }}
        @else
        ---
        @endif
    </td>

    {{-- Khối lượng & Đơn vị --}}
    <td>
        @if(!empty($item->work_volume) || !empty($item->unit))
        {{ $item->work_volume }} {{ $item->unit }}
        @else
        ---
        @endif
    </td>

    {{-- Tiêu chuẩn sử dụng --}}
    <td>{{ $item->usage_standard ?? '---' }}</td>

    {{-- File đính kèm --}}
    <td>
        @if(!empty($item->attachments))
<!--        <a href="" target="_blank">Xem file</a>-->
        @else
        ---
        @endif
    </td>

    {{-- Tổng dự toán --}}
    <td class="text-right">{{ number_format($item->total_estimate ?? 0, 0, ',', '.') }}</td>

    {{-- Phương pháp tính --}}
    <td>{{ $item->cost_method ?? '---' }}</td>

    {{-- File minh chứng --}}
    <td>
        @if(!empty($item->proof_file))
<!--        <a href="" target="_blank">Xem file</a>-->
        @else
        ---
        @endif
    </td>

    @if (auth()->user()->is_admin)
    <td class="team_col_action">
        <!--action buttons-->
        <span class="list-table-action dropdown font-size-inherit">

        <!--delete-->
        @if (isset($item->id))
            <button type="button"
                    title="Xóa khoản mục chi"
                    class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm confirm-action-danger"
                    data-confirm-title="Xóa khoản mục chi"
                    data-confirm-text="Bạn có chắc chắn muốn xóa khoản mục chi này?"
                    data-ajax-type="DELETE"
                    data-url="{{ urlResource('/expenditure-item/' . $item->id) }}">
                <i class="sl-icon-trash"></i>
            </button>
        @else
            <span class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                  data-toggle="tooltip" title="Không thể thao tác">
                <i class="sl-icon-trash"></i>
            </span>
        @endif
            <!--delete-->

            <!--edit-->
        @if (isset($item->id))
            <button type="button"
                    title="Chỉnh sửa khoản mục chi"
                    class="data-toggle-action-tooltip btn btn-outline-success btn-circle btn-sm edit-add-modal-button js-ajax-ux-request reset-target-modal-form"
                    data-toggle="modal"
                    data-target="#commonModal"
                    data-url="{{ urlResource('/expenditure-item/' . $item->id . '/edit') }}"
                    data-loading-target="commonModalBody"
                    data-modal-title="Chỉnh sửa khoản mục chi"
                    data-action-url="{{ urlResource('/expenditure-item/' . $item->id) }}"
                    data-action-method="PUT"
                    data-action-ajax-class=""
                    data-action-ajax-loading-target="team-td-container">
                <i class="sl-icon-note"></i>
            </button>
        @else
            <span class="btn btn-outline-default btn-circle btn-sm disabled {{ runtimePlaceholdeActionsButtons() }}"
                  data-toggle="tooltip" title="Không thể thao tác">
                <i class="sl-icon-note"></i>
            </span>
        @endif
            <!--edit-->

    </span>
        <!--action buttons-->
    </td>
    @endif

</tr>
@endforeach
