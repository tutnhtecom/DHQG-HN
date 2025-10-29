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
        if (!Schema::hasTable('project_management')) {
            Schema::create('project_management', function (Blueprint $table) {
                $table->id()->comment('Trường mã tự sinh');
                // I - Thông tin người lập dự án (Project Creator Information)
                // ------------------------------------------------------------------------------------------------------------------------
                // Tên Người tạo
                $table->string('creator_name', 255)->nullable(FALSE)->comment('Họ tên người lập hồ sơ');
                // Số điện thoại người
                $table->string('creator_phone', 20)->nullable(FALSE)->comment('Số điện thoại người lập');
                //Email người lập dự án
                $table->string('creator_email', 255)->nullable(FALSE)->comment('Email người lập hồ sơ');

                // II - Nội dung dự án (Project Content)
                // ------------------------------------------------------------------------------------------------------------------------
                // Tên dự án
                $table->string('project_name')->nullable(FALSE)->comment('Tên dự án đầu tư');
                // Mã dự án
                $table->string('project_code', 150)->nullable(FALSE)->comment('Mã dự án đầu tư');
                // Mã chủ đầu tư
                $table->bigInteger('project_owner_id')->nullable(FALSE)->nullable()->comment('Mã chủ đầu tư');
                // Số Giấy chứng nhận đăng ký đầu tư IRC
                $table->string('irc_certificate_number', 100)->nullable(FALSE)->comment('Số Giấy chứng nhận đăng ký đầu tư IRC');
                // Ngày cấp IRC
                $table->date('irc_issue_date')->nullable(FALSE)->comment('Ngày cấp IRC');
                // Địa điểm thực hiện dự án
                $table->string('project_location')->nullable()->default(NULL)->comment('Địa điểm thực hiện dự án');
                // Mục tiêu dự án
                $table->text('project_objectives')->nullable()->default(NULL)->comment('Mục tiêu dự án');
                // Quy mô dự án
                $table->text('project_size')->nullable()->default(NULL)->comment('Quy mô dự án');
                // ID Nguồn vốn
                $table->bigInteger('funding_source_id')->nullable(False)->comment('ID Nguồn vốn');               
                // Thời gian bắt đầu thực hiện
                $table->date('start_date')->nullable()->default(NULL)->comment('Thời gian bắt đầu thực hiện');
                // Thời gian hoàn thành dự kiến
                $table->date('end_date')->nullable()->default(NULL)->comment('Thời gian hoàn thành dự kiến');
                // ------------------------------------------------------------------------------------------------------------------------
                // 13. Có sử dụng đất không? (Land Usage)
                $table->enum('land_usage', ['0', '1'])->default('0')->comment('Có sử dụng đất không?');
                // 14. Nếu có sử dụng đất hiền thị: Nhu cầu sử dụng đất
                $table->text('land_usage_form')->nullable()->default(NULL)->comment('Nhu câu sử dụng đất');
                // 15. Nếu có nhu cầu sử dụng thì hiển thị: Hình thức sử dụng đát
                $table->string('land_usage_type')->nullable()->default(NULL)->comment('Hình thức sử dụng đất');
                // 16. Thông tin về công nghệ (Technology Information)
                $table->text('technology_info')->nullable()->default(NULL)->comment('Thông tin về công nghệ');
                // 17. Đề xuất ưu đãi, hỗ trợ đầu tư (Investment Incentives)
                $table->text('investment_incentives')->nullable()->default(NULL)->comment('Đề xuất ưu đãi, hỗ trợ đầu tư');                
                // 19. Ghi chú (Notes)
                $table->text('notes')->nullable()->default(NULL)->comment('Ghi chú (Textarea)');                
                // Người tạo
                $table->bigInteger('created_by')->nullable()->default(NULL)->comment('Người tạo');
                // Người sửa
                $table->bigInteger('updated_by')->nullable()->default(NULL)->comment('Người sửa');
                // Người xoá
                $table->bigInteger('deleted_by')->nullable()->default(NULL)->comment('Người xoá');
                // Tạo created_at, deleted_at, updated_at dạng timestamp
                $table->timestamps();
                // Xoá mềm
                $table->softDeletes();

                $table->index('project_name');
                $table->index('project_code');
                $table->index('project_owner_id');
                $table->index('funding_source_id');
                
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_management');
    }
};
