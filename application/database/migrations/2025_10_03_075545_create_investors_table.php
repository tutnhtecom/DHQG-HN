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

        if(Schema::hasTable('project_owner')) {            
            return;
        }
        Schema::create('project_owner', function (Blueprint $table) {
            $table->id()->comment('Mã định danh nhà đầu tư tự động sinh');

            // I. Thông tin về nhà đầu tư
            $table->string('investor_name')->nullable(false)->comment('Tên nhà đầu tư');
            $table->enum('investor_type', [
                'doanh_nghiep_viet_nam',
                'nha_dau_tu_nuoc_ngoai',
                'to_chuc_kinh_te_co_von_dau_tu_nuoc_ngoai',
                'ca_nhan_viet_nam',
                'ca_nhan_nuoc_ngoai',
                'lien_danh_nha_dau_tu',
            ])->nullable()->comment('Loại hình nhà đầu tư');
            $table->string('business_code')->nullable(false)->comment('Mã số doanh nghiệp hoặc mã số thuế');
            $table->string('head_office_address')->nullable()->default(null)->comment('Địa chỉ trụ sở chính');
            $table->string('contact_phone')->nullable(false)->comment('Số điện thoại liên hệ');
            $table->string('contact_email')->nullable()->default(null)->comment('Email liên hệ');
            $table->text('legal_documents')->nullable()->comment('Tài liệu chứng minh tư cách pháp lý (multi-file)');

            // II. Phần năng lực tài chính
            $table->decimal('equity_capital', 20, 2)->nullable()->default(0)->comment('Vốn chủ sở hữu');
            $table->text('capital_mobilization_plan')->nullable()->default(null)->comment('Phương án huy động vốn');
            $table->text('financial_documents')->nullable()->comment('Tài liệu chứng minh năng lực tài chính (multi-file)');

            // III. Phần kinh nghiệm thực hiện dự án
            $table->integer('similar_projects_count')->nullable()->default(0)->comment('Số lượng dự án tương tự đã thực hiện');
            $table->text('experience_description')->nullable()->default(null)->comment('Mô tả kinh nghiệm thực hiện dự án');
            $table->text('experience_documents')->nullable()->default(null)->comment('Tài liệu chứng minh kinh nghiệm (multi-file)');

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
        Schema::dropIfExists('project_owner');
    }
};
