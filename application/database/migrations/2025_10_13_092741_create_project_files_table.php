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
        if (!Schema::hasTable('project_files')) {
            Schema::create('project_files', function (Blueprint $table) {
                $table->id()->comment('Mã tự sinh của Tiến độ dự án');
                // Mã dự án
                $table->bigInteger('project_management_id')->nullable(FALSE);
                // Tiêu đề tiến độ
                $table->string('file_name')->nullable(FALSE)->comment('Đường dẫn lưu file');                                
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
                //Tạo index
                $table->index('project_management_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_files');
    }
};
