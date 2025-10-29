<?php

use App\Models\MidTermInvestmentPlans\InvestmentStructures;
use App\Models\MidTermInvestmentPlans\MidTermInvestmentPlans;
use App\Models\MidTermInvestmentPlans\ProjectPriorities;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Bảng chính: Thông tin chung về đơn vị lập kế hoạch và các thông tin khác
        Schema::create('mtip_mid_term_investment_plans', function (Blueprint $table) {
            $table->id();

            // I - Thông tin chung về đơn vị lập kế hoạch
            $table->string('agency_name')->comment('Tên cơ quan/đơn vị lập kế hoạch');
            $table->string('agency_code')->comment('Mã số đơn vị');
            $table->string('program_code')->comment('Mã chương trình/dự án đầu tư công');
            $table->date('previous_approval_date')->nullable()->comment('Ngày phê duyệt kế hoạch trước');
            $table->enum('approval_authority', array_keys(MidTermInvestmentPlans::ApprovalAuthority))->comment('Thẩm quyền phê duyệt đơn vị lập kế hoạch');
            $table->string('preparer_name')->comment('Người lập biểu');
            $table->string('preparer_position')->comment('Chức vụ người lập biểu');
            $table->string('phone_number')->nullable()->comment('Số điện thoại');
            $table->string('email')->nullable()->comment('Email');
            $table->string('contact_address')->nullable()->comment('Địa chỉ liên hệ');

            // II - Thông tin về kỳ kế hoạch
            $table->year('plan_start_year')->comment('Năm bắt đầu giai đoạn kế hoạch');
            $table->year('plan_end_year')->comment('Năm kết thúc giai đoạn kế hoạch');
            $table->date('plan_date_create')->comment('Ngày lập kế hoạch');
            $table->decimal('allocated_midterm_capital', 20)->comment('Tổng mức vốn trung hạn được giao từ cấp trên');

            // VI - Tổng mức vốn kế hoạch đầu tư công trung hạn
            $table->decimal('total_state_budget_capital', 20)->comment('Tổng mức vốn ngân sách nhà nước');
            $table->decimal('total_central_budget_capital', 20)->comment('Tổng mức vốn ngân sách trung ương');
            $table->decimal('total_local_budget_capital', 20)->comment('Tổng mức vốn ngân sách địa phương');
            $table->decimal('targeted_supplement_capital', 20)->comment('Mức vốn bổ sung có mục tiêu từ ngân sách cấp trên');
            $table->decimal('reserve_capital', 20)->comment('Số vốn dự phòng (10% theo quy định)');

            // VII - Nguyên tắc, tiêu chí, định mức phân bổ vốn
            $table->text('allocation_principles')->nullable()->comment('Nguyên tắc phân bổ vốn');
            $table->text('allocation_criteria')->nullable()->comment('Tiêu chí phân bổ vốn');
            $table->text('allocation_rates')->nullable()->comment('Định mức phân bổ vốn');

            // IX - Giải pháp thực hiện và dự kiến kết quả đạt được
            $table->text('implementation_solutions')->nullable()->comment('Các giải pháp thực hiện');
            $table->text('expected_results')->nullable()->comment('Dự kiến kết quả đạt được');
            $table->text('socioeconomic_efficiency')->nullable()->comment('Dự kiến hiệu quả kinh tế-xã hội (KBC, IRR)');
            $table->text('risks_mitigation')->nullable()->comment('Rủi ro và biện pháp giảm thiểu');

            // X - Optional input
            $table->text('proposals')->nullable()->comment('Đề xuất kiến nghị');
            $table->text('difficulties')->nullable()->comment('Khó khăn, vướng mắc');
            $table->text('solution_proposals')->nullable()->comment('Đề xuất giải pháp xử lý');
            $table->json('attachment_files')->nullable()->comment('File đính kèm');

            $table->timestamps();
            $table->softDeletes();
        });

        // III - Tình hình triển khai giai đoạn trước
        Schema::create('mtip_previous_period_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->text('summary')->nullable()->comment('Tóm tắt tình hình thực hiện kế hoạch trung hạn giai đoạn trước');
            $table->text('achieved_results')->nullable()->comment('Các chỉ tiêu, kết quả đạt được');
            $table->text('limitations')->nullable()->comment('Đánh giá những tồn tại, hạn chế');
            $table->year('year')->comment('Năm');
            $table->decimal('actual_disbursement', 20)->comment('Giải ngân thực tế (đồng)');
            $table->decimal('allocated_capital', 20)->comment('Kế hoạch vốn được giao (đồng)');
            $table->decimal('disbursement_rate', 5)->comment('Tỉ lệ giải ngân (%)');
            $table->decimal('carryover_capital', 20)->comment('Số dư vốn chuyển tiếp (đồng)');
            $table->timestamps();
        });

        // IV - Định hướng cơ cấu đầu tư
        Schema::create('mtip_investment_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->string('sector_program')->comment('Ngành/Lĩnh vực/Chương trình MTQG');
            $table->text('specific_objectives')->nullable()->comment('Mục tiêu cụ thể');
            $table->decimal('allocation_rate', 5, 2)->comment('Tỷ lệ vốn phân bổ (%)');
            $table->enum('planning_compliance', array_keys(InvestmentStructures::PlanningCompliance))->comment('Phù hợp quy hoạch');
            $table->timestamps();
        });

        // V - Vốn khác
        Schema::create('mtip_capital_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->decimal('total_investment', 20)->comment('Dự kiến tổng số vốn đầu tư');
            $table->json('private_ppp_capital')->nullable()->comment('Dự kiến huy động vốn tư nhân/PPP');
            $table->json('capital_mobilization_analysis')->nullable()->comment('Phân tích khả năng huy động các nguồn vốn');
            $table->decimal('central_budget_capital', 20)->comment('Vốn ngân sách trung ương');
            $table->decimal('local_budget_capital', 20)->comment('Vốn ngân sách địa phương');
            $table->decimal('oda_preferential_loan', 20)->comment('Vốn ODA, vay ưu đãi');
            $table->decimal('public_unit_capital', 20)->comment('Vốn từ nguồn thu hợp pháp của đơn vị sự nghiệp công lập');
            $table->string('other_capital_title')->nullable()->comment('Tiêu đề vốn khác');
            $table->decimal('other_capital_amount', 20)->nullable()->comment('Số tiền vốn khác');
            $table->decimal('other_capital_rate', 5)->nullable()->comment('Tỉ lệ vốn khác (%)');
            $table->timestamps();
        });

        // VI - Vốn ODA/vay ưu đãi chi tiết
        Schema::create('mtip_oda_loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->string('source_name')->comment('Tên nguồn ODA/vay ưu đãi');
            $table->decimal('amount', 20)->comment('Số tiền ODA/vay ưu đãi');
            $table->timestamps();
        });

        // VI - Tổng mức vốn từng ngành/lĩnh vực
        Schema::create('mtip_sector_capitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->string('sector')->comment('Ngành/Lĩnh vực');
            $table->decimal('amount', 20)->comment('Số tiền vốn');
            $table->timestamps();
        });

        // VIII - Danh mục dự án/chương trình
        Schema::create('mtip_project_priorities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_id')->constrained('mtip_mid_term_investment_plans')->onDelete('cascade');
            $table->string('project_name')->comment('Tên dự án');
            $table->string('project_code')->comment('Mã dự án');
            $table->enum('project_group', array_keys(ProjectPriorities::ProjectGroup))->comment('Nhóm dự án');
            $table->string('objectives')->nullable()->comment('Mục tiêu dự án');
            $table->string('location')->comment('Địa điểm');
            $table->string('scale')->nullable()->comment('Quy mô');
            $table->decimal('total_investment', 20)->comment('Tổng mức đầu tư');
            $table->string('capital_source')->comment('Nguồn vốn');
            $table->string('implementation_period')->comment('Thời gian thực hiện');
            $table->string('yearly_allocation')->nullable()->comment('Mức vốn bố trí từng năm');
            $table->string('notes')->nullable()->comment('Ghi chú');
            $table->string('capital_balance_compliance')->nullable()->comment('Phù hợp với khả năng cân đối vốn');
            $table->string('planning_clearance_compliance')->nullable()->comment('Phù hợp quy hoạch và tiến độ giải phóng mặt bằng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mtip_project_priorities');
        Schema::dropIfExists('mtip_sector_capitals');
        Schema::dropIfExists('mtip_oda_loans');
        Schema::dropIfExists('mtip_capital_sources');
        Schema::dropIfExists('mtip_investment_structures');
        Schema::dropIfExists('mtip_previous_period_results');
        Schema::dropIfExists('mtip_mid_term_investment_plans');
    }
};
