<?php

use App\Models\Supplier;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chạy migration - Tạo các bảng cho form nhà cung cấp
     */
    public function up(): void
    {
        // Bảng chính: suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255)
                ->comment('1. Tên nhà cung cấp');
            $table->string('code', 50)
                ->unique()
                ->comment('2. Mã nhà cung cấp (input text)');
            $table->enum('type', array_keys(Supplier::TYPE))
                ->comment('3. Loại nhà cung cấp: Tổ chức / Doanh nghiệp / Cá nhân');

            // 4. Mục 3a Tố chức / Doanh nghiệp
            $table->string('registration_number', 100)->nullable()
                ->comment('4a. Số Giấy chứng nhận ĐKKD / giấy phép hoạt động (input text)');
            $table->date('registration_issue_date')->nullable()
                ->comment('4b. Ngày cấp (date select)');
            $table->string('registration_issue_place', 255)->nullable()
                ->comment('4c. Nơi cấp (input text)');
            $table->text('business_field')->nullable()
                ->comment('4d. Ngành nghề kinh doanh / chức năng nhiệm vụ (textarea)');

            // 5. Mục 3b Doanh nghiệp
            $table->string('legal_representative_name', 255)->nullable()
                ->comment('5a. Họ tên người đại diện theo pháp luật');
            $table->string('legal_representative_position', 100)->nullable()
                ->comment('5b. Chức vụ');
            $table->string('legal_representative_contact_phone', 20)->nullable()
                ->comment('5c. Số điện thoại liên hệ');
            $table->string('legal_representative_contact_email', 255)->nullable()
                ->comment('5d. Email');

            // 6. Thông tin cá nhân
            $table->string('id_card_number', 50)->nullable()
                ->comment('6b. Số CMND/CCCD/Hộ chiếu (cá nhân)');
            $table->date('dob')->nullable()
                ->comment('6c. Ngày sinh (cá nhân)');
            $table->string('permanent_address')->nullable()
                ->comment('6d. Địa chỉ thường trú (cá nhân)');
            $table->text('education_background')->nullable()
                ->comment('6e. Trình độ chuyên môn / nghiệp vụ (cá nhân)');
            $table->enum('military_status', ['sufficient', 'insufficient'])->default('sufficient')
                ->comment('6f. Năng lực hành vi dân sự (radio: Đủ / Không đủ)');
            $table->boolean('has_criminal_record')->default(false)
                ->comment('6g. Có bị truy cứu trách nhiệm hình sự không? (radio: Có / Không)');

            $table->enum('legal_status', array_keys(Supplier::LEGAL_STATUS))
                ->comment('7. Tình trạng pháp lý (select: Đang hoạt động / Đang giải thể / Bị thu hồi / Tạm dừng thanh toán)');

            $table->text('head_office_address')
                ->comment('8. Địa chỉ trụ sở chính');

            // Năng lực tài chính
            $table->json('financial_summary')->nullable()
                ->comment('II.1a. Doanh thu 3 năm gần nhất, Tổng tài sản, Nợ phải trả (JSON: [doanh_thu_2023, doanh_thu_2022, ...])');
            $table->json('financial_reports')->nullable()
                ->comment('II.1b. Báo cáo tài chính kiểm toán (JSON array đường dẫn file upload multi)');

            $table->json('certificates')->nullable()
                ->comment('II.4. Chứng chỉ, giấy phép (JSON array đường dẫn file upload multi)');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // Bảng phụ: supplier_experiences - Kinh nghiệm thực hiện (multi row)
        Schema::create('supplier_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade')
                ->comment('FK: suppliers.id');

            $table->string('project_name', 500)
                ->comment('II.3a. Tên dự án/công trình');
            $table->decimal('price_value', 20)
                ->comment('II.3b. Giá trị (VND)');
            $table->string('investor', 500)
                ->comment('II.3c. Chủ đầu tư');
            $table->string('completion_time', 100)
                ->comment('II.3d. Thời gian hoàn thành');
            $table->json('evidence_files')->nullable()
                ->comment('II.3e. Biên bản nghiệm thu (JSON array đường dẫn file upload multi - optional)');

            $table->timestamps();
        });
    }

    /**
     * Hoàn tác migration - Xóa các bảng
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_experiences');
        Schema::dropIfExists('suppliers');
    }
};
