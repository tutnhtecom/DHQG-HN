<?php

use App\Models\BidPackageManagement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBidPackageManagementTables extends Migration
{
    public function up()
    {
        Schema::create('bid_package_management', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // Tên gói thầu
            $table->string('code');                        // Số hiệu gói thầu
            $table->string('e_tbmt')->nullable();          // Số E-TBMT
            $table->string('project');                     // Dự án
            $table->text('content');                       // Nội dung, phạm vi công việc
            $table->decimal('price', 20, 2);               // Giá gói thầu
            $table->string('capital_source');              // Nguồn vốn
            // Hình thức lựa chọn nhà thầu
            $table->enum('selection_method', array_keys(BidPackageManagement::SELECTION_METHODS));
            // Phương thức lựa chọn nhà thầu
            $table->enum('contractor_selection_method', array_keys(BidPackageManagement::CONSTRACTOR_SELECTION_METHODS));
            // Loại hợp đồng
            $table->enum('contract_type', array_keys(BidPackageManagement::CONTRACT_TYPES));
            $table->date('start_date');                    // Thời gian thực hiện từ ngày
            $table->date('end_date');                      // Thời gian thực hiện đến ngày
            $table->boolean('is_monitored');               // Giám sát hoạt động đấu thầu
            $table->boolean('has_additional_purchase');    // Có tùy chọn mua thêm

            // Thông tin quy trình
            $table->date('plan_start_date')->nullable();
            $table->date('plan_end_date')->nullable();
            $table->date('prepare_start_date')->nullable();
            $table->date('prepare_end_date')->nullable();
            $table->date('release_start_date')->nullable();
            $table->date('release_end_date')->nullable();
            $table->date('submission_deadline')->nullable();
            $table->time('submission_time')->nullable();
            $table->date('opening_date')->nullable();
            $table->date('evaluation_start_date')->nullable();
            $table->date('evaluation_end_date')->nullable();
            $table->date('approval_date')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bid_package_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bid_package_id')->constrained('bid_package_management')->onDelete('cascade');
            $table->string('title');                      // Tiêu đề giai đoạn
            $table->decimal('price', 20, 2);             // Giá của giai đoạn
            $table->timestamps();
        });

        Schema::create('bid_package_additional_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bid_package_id')->constrained('bid_package_management')->onDelete('cascade');
            $table->string('content');                    // Nội dung tùy chọn mua thêm
            $table->decimal('estimated_price', 20, 2);    // Giá trị ước tính phần tùy chọn
            $table->timestamps();
        });

        Schema::create('bid_package_technical_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bid_package_id')->constrained('bid_package_management')->onDelete('cascade');
            $table->string('title');                      // Tiêu đề yêu cầu
            $table->text('content')->nullable();          // Nội dung yêu cầu
            $table->string('file_path')->nullable();      // Đường dẫn file đính kèm
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bid_package_technical_requirements');
        Schema::dropIfExists('bid_package_additional_purchases');
        Schema::dropIfExists('bid_package_phases');
        Schema::dropIfExists('bid_package_management');
    }
}
