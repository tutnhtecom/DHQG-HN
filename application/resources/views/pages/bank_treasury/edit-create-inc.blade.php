<div class="row mt-4">
    <div class="col-lg-12 col-md-12">
        {{-- Thông tin đơn vị --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Thông tin đơn vị</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">
                    Tên cơ quan/ đơn vị <span class="star_validate">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="unit_name" value="{{ $data->unit_name ?? '' }}" required placeholder="Nhập Tên cơ quan/ đơn vị">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Mã số đơn vị</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="unit_code" value="{{ $data->unit_code ?? '' }}" required placeholder="Nhập Mã số đơn vị">
                </div>
            </div>
            <div class="col-lg-12">
                <label class="text-left control-label col-form-label required">Địa chỉ </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="unit_address" value="{{ $data->unit_address ?? '' }}" placeholder="Nhập địa chỉ">
                </div>
            </div>
        </div>
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top:1.5rem;">
        {{-- Thông tin tài khoản --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>Thông tin tài khoản</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Tên tài khoản *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="account_name" value="{{ $data->account_name ?? '' }}" required placeholder="Nhập Thông tin tài khoản">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Số tài khoản *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="account_number" value="{{ $data->account_number ?? '' }}" required placeholder="Nhập Số tài khoản">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Loại tài khoản * </label>
                <div>
                    <select class="form-control form-control-sm" name="account_type" required>
                        <option value="#">-- Chọn Loại tài khoản --</option>
                        <option value="tai_khoan_tien_gui_thanh_toan"> Tài khoản tiền gửi thanh toán (TK thanh toán)
                        </option>
                        <option value="tai_khoan_tien_gui_chuyen_thu"> Tài khoản tiền gửi chuyên thu (thu NSNN, phí, lệ
                            phí, …)</option>
                        <option value="tai_khoan_tien_gui_chuyen_chi"> Tài khoản tiền gửi chuyên chi (chi NSNN, chi
                            thường xuyên, chi đầu tư, …)</option>
                        <option value="tai_khoan_tam_giu_tam_thu"> Tài khoản tạm giữ / tạm thu (tiền bảo lãnh, ký quỹ,
                            đặt cọc, …)</option>
                        <option value="tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban"> Tài khoản tiền gửi vốn đầu tư xây
                            dựng cơ bản</option>
                        <option value="tai_khoan_tam_ung_hoan_ung"> Tài khoản tạm ứng / hoàn ứng</option>
                        <option value="tai_khoan_du_toan"> Tài khoản dự toán (đơn vị sử dụng ngân sách mở tại KBNN)
                        </option>
                    </select>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Loại tiền tệ</label>
                <div>
                    <select class="form-control form-control-sm" name="currency_type" required>
                        <option value="#">-- Chọn Loại tiền tệ --</option>
                        <option value="VND">Đồng Việt Nam (VND)</option>
                        <option value="FOREIGN">Ngoại tệ</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-12">
                <label class="text-left control-label col-form-label required">Ngày mở tài khoản </label>
                <div>
                    <input type="date" class="form-control form-control-md" name="account_open_date" placeholder="Nhập Ngày mở tài khoản" value="{{ $data->account_open_date ?? '' }}">
                </div>
            </div>
        </div>
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top:1.5rem;">
        {{-- Thông tin ngân hàng/ kho bạc --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>Thông tin Ngân hàng/ Kho bạc</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Tên Ngân hàng / Kho bạc *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="bank_name" value="{{ $data->bank_name ?? '' }}" required placeholder="Nhập Tên Ngân hàng / Kho bạc">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Chi nhánh / Phòng giao dịch </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="bank_branch" value="{{ $data->bank_branch ?? '' }}" required placeholder="Nhập Chi nhánh / Phòng giao dịch">
                </div>
            </div>
            <div class="col-lg-12">
                <label class="text-left control-label col-form-label required">Địa chỉ chi nhánh </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="bank_branch_address"value="{{ $data->bank_branch_address ?? '' }}" required placeholder="Nhập Địa chỉ chi nhánh">
                </div>
            </div>
        </div>
        {{------------------------------------------------------------------------------------------------------------------------------}}
        <hr style="margin-top:1.5rem;">
        {{-- Người đại diện --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>Người đại diện</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Họ và tên chủ tài khoản * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="representative_name" value="{{ $data->representative_name ?? '' }}" required placeholder="Nhập Họ và tên chủ tài khoản">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Chức vụ *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="representative_position" value="{{ $data->representative_position ?? '' }}" required placeholder="Nhập Chức vụ">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Số CMND / CCCD / Hộ chiếu * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="representative_id_number" value="{{ $data->representative_id_number ?? '' }}" required placeholder="Nhập Số CMND / CCCD / Hộ chiếu">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Ngày cấp * </label>
                <div>
                    <input type="date" class="form-control form-control-md" name="representative_id_issue_date" value="{{ $data->representative_id_issue_date ?? '' }}" required placeholder="Nhập Ngày cấp">
                </div>
            </div>
            <div class="col-lg-12">
                <label class="text-left control-label col-form-label required">Nơi cấp * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="representative_id_issue_place" value="{{ $data->representative_id_issue_place ?? '' }}" required placeholder="Nhập Nơi cấp">
                </div>
            </div>
        </div>        
        {{------------------------------------------------------------------------------------------------------------------------------}}
        <hr style="margin-top:1.5rem;">
        {{-- Người được ủy quyền giao dịch (nếu có) --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>Người được ủy quyền giao dịch</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Họ và tên * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_name" value="{{ $data->authorized_name ?? '' }}" required placeholder="Nhập Họ và tên">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Chức vụ *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_position" value="{{ $data->authorized_position ?? '' }}" required placeholder="Nhập Chức vụ">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Số CMND / CCCD / Hộ chiếu * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_id_number" value="{{ $data->authorized_id_number ?? '' }}" required placeholder="Nhập Số CMND / CCCD / Hộ chiếu">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Ngày cấp * </label>
                <div>
                    <input type="date" class="form-control form-control-md" name="authorized_id_issue_date" value="{{ $data->authorized_id_issue_date ?? '' }}" required placeholder="Nhập Ngày cấp">
                </div>
            </div>
            <div class="col-lg-12">
                <label class="text-left control-label col-form-label required">Nơi cấp * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_id_issue_place" value="{{ $data->authorized_id_issue_place ?? '' }}" required placeholder="Nhập Nơi cấp">
                </div>
            </div>
        </div>
         {{------------------------------------------------------------------------------------------------------------------------------}}
        <hr style="margin-top:1.5rem;">
        {{-- Thông tin liên hệ --}}
        <div class="row">
            <div class="col-lg-12 col-md-12 add_title" style="margin-top:1rem;">
                <h5 class=""><strong>Thông tin liên hệ</strong></h5>
            </div>
        </div>
        <div class="row my-6" style="margin-top:1rem;">
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label required">Điện thoại * </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_phone" value="{{ $data->contact_phone ?? '' }}" required placeholder="Nhập Điện thoại">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <label class="text-left control-label col-form-label">Email *</label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_email" value="{{ $data->contact_email ?? '' }}" required placeholder="Nhập Email">
                </div>
            </div>            
        </div>
    </div>


    <style>
        .add_title {
            border-bottom: 1px solid #ccc;
            position: relative;
        }

        .add_title h5 {
            padding-top: 2px;
            padding-bottom: 2px;
            padding-left: 8px;
            padding-right: 0.5rem;
            display: inline-block;
            margin: 0;
            padding-bottom: 4px;
            position: absolute;
            bottom: -8px;
            left: 0px;
            color: #000;
            background: #fff;
        }

        #commonModalBody {
            padding-top: 10px;
        }
    </style>
