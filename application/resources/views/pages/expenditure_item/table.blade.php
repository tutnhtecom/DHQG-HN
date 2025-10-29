<div class="card" id="team-table-wrapper">
    <div class="card-body">
        <div class="table-responsive list-table-wrapper">
            @if(!$data->isEmpty())
            <table id="team-list-table" class="table m-t-0 m-b-0 table-hover no-wrap contact-list" data-page-size="10">
                <thead>
                <tr>
                    {{-- Người tạo --}}
                    <th class="team_col_creator_name">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_creator_name" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=creator_name&sortorder=asc') }}">
                            Người tạo
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Ngày tạo --}}
                    <th class="team_col_created_date">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_created_date" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=created_date&sortorder=asc') }}">
                            Ngày tạo
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Tên khoản mục --}}
                    <th class="team_col_item_name">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_item_name" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=item_name&sortorder=asc') }}">
                            Tên khoản mục
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Mã khoản mục --}}
                    <th class="team_col_item_code">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_item_code" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=item_code&sortorder=asc') }}">
                            Mã khoản mục
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Loại chi phí --}}
                    <th class="team_col_item_type">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_item_type" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=item_type&sortorder=asc') }}">
                            Loại chi phí
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Dự án --}}
                    <th class="team_col_project">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_project" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=project_id&sortorder=asc') }}">
                            Dự án liên quan
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Đơn vị thực hiện --}}
                    <th class="team_col_execution_unit">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_execution_unit" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=execution_unit&sortorder=asc') }}">
                            Đơn vị thực hiện
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Tên đơn vị --}}
                    <th class="team_col_unit_name">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_unit_name" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=investor_name&sortorder=asc') }}">
                            Tên đơn vị
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Khối lượng & Đơn vị --}}
                    <th class="team_col_work_volume">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_work_volume" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=work_volume&sortorder=asc') }}">
                            Khối lượng & Đơn vị
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Tiêu chuẩn sử dụng --}}
                    <th class="team_col_usage_standard">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_usage_standard" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=usage_standard&sortorder=asc') }}">
                            Tiêu chuẩn sử dụng
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- File đính kèm --}}
                    <th class="team_col_attachments">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_attachments" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=attachments&sortorder=asc') }}">
                            File đính kèm
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Tổng dự toán --}}
                    <th class="team_col_total_estimate">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_total_estimate" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=total_estimate&sortorder=asc') }}">
                            Tổng dự toán
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- Phương pháp tính --}}
                    <th class="team_col_cost_method">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_cost_method" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=cost_method&sortorder=asc') }}">
                            Phương pháp tính
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    {{-- File minh chứng --}}
                    <th class="team_col_proof_file">
                        <a class="js-ajax-ux-request js-list-sorting" id="sort_proof_file" href="javascript:void(0)"
                           data-url="{{ urlResource('/expenditure-item?action=sort&orderby=proof_file&sortorder=asc') }}">
                            File minh chứng
                            <span class="sorting-icons"><i class="ti-arrows-vertical"></i></span>
                        </a>
                    </th>

                    @if (auth()->user()->is_admin)
                    <th class="team_col_action"><a href="javascript:void(0)">Hành động</a></th>
                    @endif
                </tr>
                </thead>

                <tbody id="team-td-container">
                @include('pages.expenditure_item.ajax')
                </tbody>

                <tfoot>
                <tr>
                    <td colspan="20">@include('misc.load-more-button')</td>
                </tr>
                </tfoot>
            </table>
            @else
            @include('notifications.no-results-found')
            @endif
        </div>
    </div>
</div>

<style>
    #team-list-table {
        max-height: 450px;
        overflow-y: auto;
        overflow-x: auto;
    }
    #team-list-table thead th {
        position: sticky;
        top: 0;
        background-color: #f7f7f7;
        z-index: 10;
    }
    .sorting-icons { margin-left: 5px; color: #777; }
</style>