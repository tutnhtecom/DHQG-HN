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
        if(Schema::hasTable('bank_treasury')) {
            return;
        }        
        Schema::create('bank_treasury', function (Blueprint $table) {
               $table->id()->comment('Khóa chính tự tăng');

            // 1. Thông tin đơn vị
            $table->string('unit_name')->nullable(FALSE)->comment('Tên cơ quan / đơn vị');
            $table->string('unit_code')->nullable(FALSE)->comment('Mã số đơn vị (nếu có)');
            $table->string('unit_address')->nullable()->default(NULL)->comment('Địa chỉ liên hệ');

            // 2. Thông tin tài khoản
            $table->string('account_name')->nullable(false)->comment('Tên tài khoản');
            $table->string('account_number')->nullable(false)->comment('Số tài khoản');
            $table->enum('account_type', [
                "tai_khoan_tien_gui_thanh_toan",
                "tai_khoan_tien_gui_chuyen_thu",
                "tai_khoan_tien_gui_chuyen_chi",
                "tai_khoan_tam_giu_tam_thu",
                "tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban",
                "tai_khoan_tam_ung_hoan_ung",
                "tai_khoan_du_toan",
            ])->nullable(FALSE)->comment('Loại tài khoản ngân hàng / kho bạc');            
            $table->enum('currency_type', [
                'VND',      // Đồng Việt Nam
                'FOREIGN',  // Ngoại tệ
            ])->default('VND')->comment('Loại tiền tệ: VND (Đồng Việt Nam), FOREIGN (Ngoại tệ)');
            $table->date('account_open_date')->nullable()->comment('Ngày mở tài khoản');

            // 3. Thông tin Ngân hàng / Kho bạc
            $table->string('bank_name')->nullable(FALSE)->comment('Tên Ngân hàng / Kho bạc');
            $table->string('bank_branch')->nullable(false)->comment('Chi nhánh / Phòng giao dịch');
            $table->string('bank_branch_address')->nullable(false)->comment('Địa chỉ chi nhánh ngân hàng / kho bạc');

            // 4. Người đại diện
            $table->string('representative_name')->nullable(false)->comment('Họ và tên chủ tài khoản');
            $table->string('representative_position')->nullable(false)->comment('Chức vụ người đại diện');
            $table->string('representative_id_number')->nullable(false)->comment('Số CMND / CCCD / Hộ chiếu của người đại diện');
            $table->date('representative_id_issue_date')->nullable(false)->comment('Ngày cấp giấy tờ của người đại diện');
            $table->string('representative_id_issue_place')->nullable(false)->comment('Nơi cấp giấy tờ của người đại diện');

            // 5. Người được ủy quyền giao dịch (nếu có)
            $table->string('authorized_name')->nullable(false)->comment('Họ và tên người được ủy quyền');
            $table->string('authorized_position')->nullable(false)->comment('Chức vụ người được ủy quyền');
            $table->string('authorized_id_number')->nullable(false)->comment('Số CMND / CCCD / Hộ chiếu của người được ủy quyền');
            $table->date('authorized_id_issue_date')->nullable(false)->comment('Ngày cấp giấy tờ của người được ủy quyền');
            $table->string('authorized_id_issue_place')->nullable(false)->comment('Nơi cấp giấy tờ của người được ủy quyền');

            // 6. Thông tin liên hệ
            $table->string('contact_phone', 20)->nullable(false)->comment('Số điện thoại liên hệ');
            $table->string('contact_email')->nullable(false)->comment('Email liên hệ');
            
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
        Schema::dropIfExists('bank_treasury');
    }
};
