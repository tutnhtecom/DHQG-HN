<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if(Schema::hasTable('funding_sources')) {
            return;
        }
        Schema::create('funding_sources', function (Blueprint $table) {
            $table->id()->comment('Trường tự sinh');
            // 1. Tên nguồn vốn
            $table->string('name', 255)->nullable(false)->comment('Tên nguồn vốn');
            // 2. Mã nguồn vốn (input text)
            $table->string('code', 50)->nullable(false)->comment('Mã nguồn vốn (duy nhất)');
            // 3. Loại nguồn vốn (select input)
            $table->enum('types', [
                'ngan_sach_trung_uong',         // a. Ngân sách trung ương
                'ngan_sach_dia_phuong',         // b. Ngân sách địa phương
                'von_oda',                      // c. Vốn ODA
                'von_vay_uu_dai_nuoc_ngoai',    // d. Vốn vay ưu đãi nước ngoài
                'von_trai_phieu_chinh_phu',     // e. Vốn trái phiếu Chính phủ
                'von_vay_thuong_mai',           // f. Vốn vay thương mại
                'von_doanh_nghiep',             // g. Vốn doanh nghiệp
                'von_khac',                     // h. Vốn vay khác
                'von_doi_ung'                   // i. Vốn đối ứng
            ])->nullable(false)->comment('Loại nguồn vốn');
            // 4. Năm kế hoạch (select input - từ 10 năm trước tới 50 năm sau)
            $table->year('plan_year')->nullable(false)->comment('Năm kế hoạch sử dụng vốn');
            // 5. Quyết định cấp vốn
            $table->string('decision_number', 100)->nullable()->comment('Số quyết định cấp vốn');
            // Ngày ban hành quyết định    
            $table->date('decision_date')->nullable()->comment('Ngày ban hành quyết định');
            // Cơ quan ban hành quyết định cấp vốn
            $table->string('issuing_authority', 255)->nullable()->comment('Cơ quan ban hành quyết định cấp vốn');
            // Đường dẫn file bản sao quyết định
            $table->string('decision_file', 500)->nullable()->comment('Đường dẫn file bản sao quyết định');
            // 6. Tổng số vốn được giao
            $table->decimal('total_allocated_amount', 20, 2)->default(0)->comment('Tổng số vốn được giao (VNĐ)');
            // 7. Tình trạng nguồn vốn (select input các option dưới đây)
            $table->enum('status', [
                'da_giai_ngan',         // a. Đã giải ngân
                'dang_cho_giai_ngan',   // b. Đang chờ giải ngân
                'da_su_dung_het'        // c. Đã sử dụng hết
            ])->default('dang_cho_giai_ngan')->comment('Tình trạng nguồn vốn');
            // 8. Nếu mục 7 là "Đã giải ngân" thì thêm các input sau:
            $table->decimal('disbursed_amount', 20, 2)->nullable()->default(0)->comment('Số tiền đã giải ngân (VNĐ)');
            // Số tiền còn lại (VNĐ)
            $table->decimal('remaining_amount', 20, 2)->nullable()->default(0)->comment('Số tiền còn lại (VNĐ)');
            // 9. Mục đích sử dụng vốn (textarea)
            $table->text('purpose')->nullable()->comment('Mục đích sử dụng vốn');
            // 10. Đơn vị quản lý nguồn vốn (input text là được)
            $table->string('management_unit', 255)->nullable()->comment('Đơn vị quản lý nguồn vốn');
            // 11. Ghi chú (textarea)
            $table->text('notes')->nullable()->comment('Ghi chú bổ sung');
            // 12. Thông tin trạng thái bản ghi
            $table->smallInteger('is_active')->default(true)->comment('Trạng thái hoạt động');
            // Người tạo
            $table->bigInteger('created_by')->default(true)->comment('Người tạo');
            // Người sửa
            $table->bigInteger('updated_by')->default(true)->comment('Người sửa');
            // Người xoá
            $table->bigInteger('deleted_by')->default(true)->comment('Người xoá');
            // Tạo created_at, deleted_at, updated_at dạng timestamp
            $table->timestamps();
            // Xoá mềm
            $table->softDeletes();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funding_sources');
    }
};
