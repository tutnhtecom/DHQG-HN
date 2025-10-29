<div class="row ">
    <div class="col-lg-12 col-md-12">        
        {{-- Thông tin đơn vị --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Thông tin đơn vị</strong></h5>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6" id="state_treasury_unit_name">
                <label class="text-left control-label col-form-label required">
                    Tên cơ quan/ đơn vị sử dụng ngân sách
                    
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="unit_name"
                        value="{{ $data->unit_name ?? ''}}" required placeholder="Nhập tên cơ quan/ đơn vị" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_unit_code">
                <label class="text-left control-label col-form-label">
                    Mã số đơn vị quan hệ ngân sách
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="unit_code"
                        value="{{ $data->unit_code ?? '' }}" placeholder="Nhập mã số đơn vị" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_parent_agency">
                <label class="text-left control-label col-form-label required">
                    Cơ quan chủ quản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="parent_agency"
                        value="{{ $data->parent_agency ?? '' }}" required placeholder="Nhập cơ quan chủ quản" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_contact_address">
                <label class="text-left control-label col-form-label required">
                    Địa chỉ liên hệ 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_address"
                        value="{{ $data->contact_address ?? '' }}" required placeholder="Nhập Địa chỉ liên hệ" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_phone">
                <label class="text-left control-label col-form-label required">
                    Điện thoại 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="phone" value="{{ $data->phone ?? ''}}" required placeholder="Nhập Số điện thoại" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_email">
                <label class="text-left control-label col-form-label">
                    Email liên hệ
                </label>
                <div>
                    <input type="email" class="form-control form-control-sm" name="email"
                        value="{{ $data->email ?? ''}}" placeholder="Nhập Email liên hệ" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top: 1.3rem" />
        {{-- Thông tin tài khoản --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Thông tin tài khoản</strong></h5>
            </div>
        </div>
        <div class="row my-6">
            <div class="col-lg-6 col-md-6" id="state_treasury_account_name">
                <label class="text-left control-label col-form-label required">
                    Tên tài khoản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="account_name"
                        value="{{ $data->account_name ?? ''}}" required placeholder="Nhập Tên tài khoản" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_account_number">
                <label class="text-left control-label col-form-label required">
                    Số tài khoản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="account_number"
                        value="{{ $data->account_number ?? ''}}" required placeholder="Nhập Số tài khoản" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_account_type">
                <label class="text-left control-label col-form-label required">
                    Loại tài khoản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <select class="form-control form-control-sm" name="account_type" required>
                        <option value="#">Chọn loại tài khoản</option>
                        <option value="tai_khoan_tien_gui_thanh_toan"  
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tien_gui_thanh_toan' > 0 ? 'selected' : '') @endif>
                            Tài khoản tiền gửi thanh toán (TK thanh toán)
                        </option>
                        <option value="tai_khoan_tien_gui_chuyen_thu" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tien_gui_chuyen_thu' > 0 ? 'selected' : '') @endif>
                            Tài khoản tiền gửi chuyên thu (thu NSNN, phí, lệ phí, …)
                        </option>
                        <option value="tai_khoan_tien_gui_chuyen_chi" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tien_gui_chuyen_chi' > 0 ? 'selected' : '') @endif>
                            Tài khoản tiền gửi chuyên chi (chi NSNN, chi thường xuyên, chi đầu tư,
                            …)
                        </option>
                        <option value="tai_khoan_tam_giu_tam_thu" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tam_giu_tam_thu' > 0 ? 'selected' : '') @endif>
                            Tài khoản tạm giữ / tạm thu (tiền bảo lãnh, ký quỹ, đặt cọc, …)
                        </option>
                        <option value="tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban' > 0 ? 'selected' : '') @endif>
                            Tài khoản tiền gửi vốn đầu tư xây dựng cơ bản
                        </option>
                        <option value="tai_khoan_tam_ung_hoan_ung" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_tam_ung_hoan_ung' > 0 ? 'selected' : '') @endif>
                            Tài khoản tạm ứng / hoàn ứng
                        </option>
                        <option value="tai_khoan_du_toan" 
                            @if(isset($data->account_type) && $data->account_type == 'tai_khoan_du_toan' > 0 ? 'selected' : '') @endif>
                            Tài khoản dự toán (đơn vị sử dụng ngân sách mở tại KBNN)
                        </option>
                    </select>
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_currency_type">
                <label class="text-left control-label col-form-label required">
                    Loại tiền tệ 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <select class="form-control form-control-sm" name="currency_type" required>
                        <option value="#">Chọn loại tiền tệ</option>
                        <option value="VND" @if(isset($data->currency_type) && $data->currency_type == 'VND' > 0 ? 'selected' : '') @endif>
                            Đồng Việt Nam (VND)
                        </option>
                        <option value="FOREIGN" @if(isset($data->currency_type) && $data->currency_type == 'FOREIGN' > 0 ? 'selected' : '') @endif>
                            Ngoại tệ
                        </option>
                    </select>
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-12 col-md-12" id="state_treasury_account_opened_at">
                <label class="text-left control-label col-form-label required">
                    Ngày mở tài khoản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="date" class="form-control form-control-sm" name="account_opened_at"
                        value="{{ $data->account_opened_at ?? ''}}" required />
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top: 1.3rem" />
        {{-- Thông tin ngân hàng/ kho bạc --}}
        {{-- --------------------------------------------------------------------------------------------------------------------- --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Kho bạc Nhà nước nơi mở tài khoản</strong></h5>
            </div>
        </div>
        <div class="row my-6">
            <div class="col-lg-6 col-md-6" id="state_treasury_treasury_name">
                <label class="text-left control-label col-form-label required">
                    Tên Kho bạc Nhà nước (tỉnh/huyện)
                    
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="treasury_name"
                        value="{{ $data->treasury_name ?? ''}}" required placeholder="Nhập tên Kho bạc Nhà nước" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_treasury_code">
                <label class="text-left control-label col-form-label">
                    Mã số Kho bạc
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="treasury_code"
                        value="{{ $data->treasury_code ?? ''}}" placeholder="Nhập Mã số Kho bạc" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-12" id="state_treasury_treasury_address">
                <label class="text-left control-label col-form-label required">
                    Địa chỉ Kho bạc
                    
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="treasury_address"
                        value="{{ $data->treasury_address ?? ''}}" required placeholder="Nhập Địa chỉ Kho bạc" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>
        {{-- -------------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top: 1.3rem" />
        {{-- Người đại diện --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Người đại diện theo pháp luật của đơn vị</strong></h5>
            </div>
        </div>
        <div class="row my-6">
            <!-- Họ và tên chủ tài khoản -->
            <div class="col-lg-6 col-md-6" id="state_treasury_legal_representative_name">
                <label class="text-left control-label col-form-label required">
                    Họ và tên chủ tài khoản 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="legal_representative_name"
                        value="{{ $data->legal_representative_name ?? ''}}"
                        required placeholder="Nhập Họ và tên chủ tài khoản" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Chức vụ -->
            <div class="col-lg-6 col-md-6" id="state_treasury_legal_representative_position">
                <label class="text-left control-label col-form-label required">
                    Chức vụ 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="legal_representative_position"
                        required placeholder="Nhập Chức vụ"
                        value="{{ $data->legal_representative_position ?? '' }}" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Số CMND / CCCD / Hộ chiếu -->
            <div class="col-lg-6 col-md-6" id="state_treasury_legal_representative_id">
                <label class="text-left control-label col-form-label required">
                    Số CMND / CCCD / Hộ chiếu
                    
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="legal_representative_id"
                        placeholder="Nhập Số CMND / CCCD / Hộ chiếu"
                        value="{{ $data->legal_representative_id ?? '' }}" required />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Ngày cấp -->
            <div class="col-lg-6 col-md-6" id="state_treasury_legal_representative_issued_date">
                <label class="text-left control-label col-form-label required">
                    Ngày cấp 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="date" class="form-control form-control-sm"
                        name="legal_representative_issued_date" required placeholder="Nhập Ngày cấp"
                        value="{{ $data->legal_representative_issued_date ?? '' }}" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Nơi cấp -->
            <div class="col-lg-12" id="state_treasury_legal_representative_issued_place">
                <label class="text-left control-label col-form-label required">
                    Nơi cấp 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm"
                        name="legal_representative_issued_place" required placeholder="Nhập Nơi cấp"
                        value="{{ $data->legal_representative_issued_place ?? '' }}" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>
        {{-- -------------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top: 1.3rem" />
        {{-- Người được ủy quyền giao dịch (nếu có) --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Người được ủy quyền giao dịch</strong></h5>
            </div>
        </div>
        <div class="row my-6">
            <!-- Họ và tên -->
            <div class="col-lg-6 col-md-6" id="state_treasury_authorized_name">
                <label class="text-left control-label col-form-label required">
                    Họ và tên 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_person_name"
                        value="{{ $data->authorized_person_name ?? ''}}" required placeholder="Nhập Họ và tên" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Chức vụ -->
            <div class="col-lg-6 col-md-6" id="state_treasury_authorized_person_position">
                <label class="text-left control-label col-form-label required">
                    Chức vụ 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_person_position"
                        value="{{$data->authorized_person_position ?? ''}}" required
                        placeholder="Nhập Chức vụ" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Số CMND / CCCD / Hộ chiếu -->
            <div class="col-lg-6 col-md-6" id="state_treasury_authorized_person_id">
                <label class="text-left control-label col-form-label required">
                    Số CMND / CCCD / Hộ chiếu 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_person_id"
                        placeholder="Nhập Số CMND / CCCD / Hộ chiếu"
                        value="{{ $data->authorized_person_id ?? '' }}" required />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Ngày cấp -->
            <div class="col-lg-6 col-md-6" id="state_treasury_authorized_person_issued_date">
                <label class="text-left control-label col-form-label required">
                    Ngày cấp 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="date" class="form-control form-control-sm" name="authorized_person_issued_date"
                        value="{{ $data->authorized_person_issued_date ?? '' }}" required placeholder="Nhập Ngày cấp" />
                </div>
                <p class="error-input mt-2"></p>
            </div>

            <!-- Nơi cấp -->
            <div class="col-lg-12 col-md-12" id="state_treasury_authorized_person_issued_place">
                <label class="text-left control-label col-form-label required">
                    Nơi cấp 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="authorized_person_issued_place"
                        value="{{ old('authorized_person_issued_place', $data->authorized_person_issued_place ?? '') ?? ''}}"
                        required placeholder="Nhập Nơi cấp" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
        </div>
        {{-- -------------------------------------------------------------------------------------------------------------------------- --}}
        <hr style="margin-top: 1.3rem" />
        {{-- Thông tin liên hệ --}}
        <div class="row" style="margin-top: 1.5rem; margin-bottom: 0.5rem">
            <div class="col-lg-12 col-md-12 add_title">
                <h5 class=""><strong>Thông tin liên hệ</strong></h5>
            </div>
        </div>
        <div class="row my-6">
            <div class="col-lg-6 col-md-6" id="state_treasury_contact_phone">
                <label class="text-left control-label col-form-label required">
                    Điện thoại 
                    <span class="star_validate text-danger">*</span>
                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_phone"
                        value="{{ $data->contact_phone ?? ''}}" required placeholder="Nhập điện thoại" />
                </div>
                <p class="error-input mt-2"></p>
            </div>
            <div class="col-lg-6 col-md-6" id="state_treasury_contact_email">
                <label class="text-left control-label col-form-label">
                    Email 
                    <span class="star_validate text-danger">*</span>

                </label>
                <div>
                    <input type="text" class="form-control form-control-sm" name="contact_email"
                        value="{{ $data->contact_email ?? ''}}" required placeholder="Nhập Email" />
                </div>
                <p class="error-input mt-2"></p>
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
        padding-top: 0 !important;
        margin-top: 0 !important;
    }

    .star_validate {
        color: red !important;
    }
</style>
