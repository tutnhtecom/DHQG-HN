<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        /**
         * BẢNG CHÍNH: public_investment_plans
         * Lưu thông tin tổng hợp của kế hoạch đầu tư công
         */
        Schema::create('public_investment_plans', function (Blueprint $table) {
            $table->id();

            // I - Thông tin chung về đơn vị lập kế hoạch
            $table->string('agency_name')->comment('Tên cơ quan đơn vị lập kế hoạch');
            $table->string('agency_code')->nullable()->comment('Mã số đơn vị');
            $table->string('agency_address')->nullable()->comment('Địa chỉ liên hệ');
            $table->string('creator_name')->nullable()->comment('Người lập biểu');
            $table->string('creator_position')->nullable()->comment('Chức vụ người lập biểu');
            $table->string('contact_phone', 20)->nullable()->comment('Số điện thoại liên hệ');
            $table->string('contact_email')->nullable()->comment('Email liên hệ');

            // II - Thông tin về kỳ kế hoạch
            $table->year('plan_year')->comment('Năm kế hoạch');
            $table->date('plan_created_date')->nullable()->comment('Ngày lập kế hoạch');

            // III - Tình hình thực hiện kế hoạch năm trước
            $table->text('previous_summary')->nullable()->comment('Tóm tắt tình hình thực hiện kế hoạch năm trước');
            $table->text('previous_limitations')->nullable()->comment('Đánh giá tồn tại hạn chế');

            // IV - Định hướng đầu tư công
            $table->text('investment_orientation')->nullable()->comment('Định hướng đầu tư công năm kế hoạch');
            $table->text('investment_goals')->nullable()->comment('Mục tiêu đầu tư công năm kế hoạch');

            // V - Tổng hợp nguồn vốn
            $table->decimal('total_investment', 20)->nullable()->comment('Dự kiến tổng số vốn đầu tư');
            $table->text('capital_analysis')->nullable()->comment('Phân tích khả năng huy động các nguồn vốn');
            $table->decimal('central_budget', 20)->nullable()->comment('Vốn ngân sách trung ương');
            $table->decimal('local_budget', 20)->nullable()->comment('Vốn ngân sách địa phương');
            $table->decimal('oda_loan', 20)->nullable()->comment('Vốn ODA và vay ưu đãi');

            // VII - Giải pháp điều hành
            $table->text('management_solutions')->nullable()->comment('Các giải pháp điều hành tổ chức thực hiện');

            // VIII - Optional
            $table->text('proposals')->nullable()->comment('Đề xuất kiến nghị');
            $table->text('difficulties')->nullable()->comment('Khó khăn vướng mắc');
            $table->text('proposed_solutions')->nullable()->comment('Đề xuất giải pháp xử lý');

            // Trạng thái
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])
                ->default('draft')
                ->comment('Trạng thái kế hoạch: draft - nhập liệu, submitted - đã gửi, approved - phê duyệt, rejected - từ chối');

            $table->softDeletes();
            $table->timestamps();
        });

        /**
         * III - Bảng chỉ tiêu kết quả đạt được
         */
        Schema::create('public_investment_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')
                ->constrained('public_investment_plans')
                ->onDelete('cascade');
            $table->string('title')->comment('Tiêu đề chỉ tiêu');
            $table->text('result')->nullable()->comment('Kết quả đạt được');
            $table->timestamps();
        });

        /**
         * V - Bảng cơ cấu nguồn vốn khác
         */
        Schema::create('public_investment_other_capitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')
                ->constrained('public_investment_plans')
                ->onDelete('cascade');
            $table->string('source')->comment('Nguồn vốn khác');
            $table->decimal('amount', 20)->default(0)->comment('Số tiền');
            $table->timestamps();
        });

        /**
         * VI - Bảng danh mục dự án chương trình nhiệm vụ
         */
        Schema::create('public_investment_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')
                ->constrained('public_investment_plans')
                ->onDelete('cascade');
            $table->string('name')->comment('Tên dự án chương trình nhiệm vụ');
            $table->text('objective')->nullable()->comment('Mục tiêu');
            $table->string('location')->nullable()->comment('Địa điểm');
            $table->string('scale')->nullable()->comment('Quy mô');
            $table->decimal('total_investment', 20)->nullable()->comment('Tổng mức đầu tư');
            $table->string('capital_source')->nullable()->comment('Nguồn vốn');
            $table->string('duration')->nullable()->comment('Thời gian thực hiện');
            $table->decimal('allocation', 20)->nullable()->comment('Mức vốn bố trí năm kế hoạch');
            $table->text('note')->nullable()->comment('Ghi chú');
            $table->timestamps();
        });

        /**
         * VII - Bảng chỉ tiêu dự kiến kết quả đạt được
         */
        Schema::create('public_investment_expected_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')
                ->constrained('public_investment_plans')
                ->onDelete('cascade');
            $table->string('indicator')->comment('Chỉ tiêu');
            $table->string('expected_value')->nullable()->comment('Giá trị dự kiến');
            $table->timestamps();
        });

        /**
         * VIII - Bảng file đính kèm
         */
        Schema::create('public_investment_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')
                ->constrained('public_investment_plans')
                ->onDelete('cascade');
            $table->string('file_path')->comment('Đường dẫn file đính kèm');
            $table->string('file_name')->nullable()->comment('Tên file hiển thị');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_investment_attachments');
        Schema::dropIfExists('public_investment_expected_results');
        Schema::dropIfExists('public_investment_projects');
        Schema::dropIfExists('public_investment_other_capitals');
        Schema::dropIfExists('public_investment_targets');
        Schema::dropIfExists('public_investment_plans');
    }
};
