<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('bank_treasury')) {
            return;
        }
        Schema::create('state_treasury', function (Blueprint $table) {
            $table->id()->comment('Khóa chính tự tăng');
            // 1. Thông tin đơn vị mở tài khoản
            $table->string('unit_name')->comment('Tên cơ quan/đơn vị sử dụng ngân sách');
            $table->string('unit_code')->nullable()->comment('Mã số đơn vị quan hệ ngân sách (nếu có)');
            $table->string('parent_agency')->comment('Cơ quan chủ quản');
            $table->string('contact_address')->comment('Địa chỉ liên hệ');
            $table->string('phone', 20)->comment('Số điện thoại liên hệ');
            $table->string('email')->nullable()->comment('Email liên hệ (Optional)');

            // 2. Thông tin tài khoản
            $table->string('account_name')->comment('Tên tài khoản');
            $table->string('account_number')->comment('Số tài khoản (do KBNN cấp)');
            $table->enum('account_type', [
                "tai_khoan_tien_gui_thanh_toan",
                "tai_khoan_tien_gui_chuyen_thu",
                "tai_khoan_tien_gui_chuyen_chi",
                "tai_khoan_tam_giu_tam_thu",
                "tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban",
                "tai_khoan_tam_ung_hoan_ung",
                "tai_khoan_du_toan",
            ])->nullable(FALSE)->comment('Loại tài khoản (theo danh mục quy định)');
            $table->enum('currency_type', ['VND', 'FOREIGN'])->default('VND')->comment('Loại tiền tệ: VND = Đồng Việt Nam, FOREIGN = Ngoại tệ');
            $table->date('account_opened_at')->comment('Ngày mở tài khoản');

            // 3. Kho bạc Nhà nước nơi mở tài khoản
            $table->string('treasury_name')->comment('Tên Kho bạc Nhà nước (tỉnh/huyện)');
            $table->string('treasury_code')->nullable()->comment('Mã số Kho bạc (nếu có)');
            $table->string('treasury_address')->comment('Địa chỉ Kho bạc');

            // 4. Người đại diện theo pháp luật của đơn vị
            $table->string('legal_representative_name')->comment('Họ và tên chủ tài khoản');
            $table->string('legal_representative_position')->comment('Chức vụ');
            $table->string('legal_representative_id')->comment('Số CMND/CCCD/Hộ chiếu');
            $table->date('legal_representative_issued_date')->comment('Ngày cấp');
            $table->string('legal_representative_issued_place')->comment('Nơi cấp');

            // 5. Người được ủy quyền giao dịch (nếu có)
            $table->string('authorized_person_name')->nullable()->comment('Họ và tên người được ủy quyền');
            $table->string('authorized_person_position')->nullable()->comment('Chức vụ người được ủy quyền');
            $table->string('authorized_person_id')->nullable()->comment('Số CMND/CCCD/Hộ chiếu');
            $table->date('authorized_person_issued_date')->nullable()->comment('Ngày cấp (ủy quyền)');
            $table->string('authorized_person_issued_place')->nullable()->comment('Nơi cấp (ủy quyền)');

            // 6. Thông tin liên hệ bổ sung
            $table->string('contact_phone', 20)->comment('Điện thoại liên hệ');
            $table->string('contact_email')->nullable()->comment('Email liên hệ');

            $table->bigInteger('created_by')->nullable(TRUE)->comment('Thông tin người tạo');
            $table->bigInteger('updated_by')->nullable(TRUE)->comment('Thông tin người sửa');
            $table->bigInteger('deleted_by')->nullable(TRUE)->comment('Thông tin người xoá');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('state_treasury');
    }
};
