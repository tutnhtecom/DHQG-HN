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
        if (!Schema::hasTable('project_schedules')) {
            Schema::create('project_schedules', function (Blueprint $table) {
                $table->id()->comment('Mã tự sinh của Tiến độ dự án');
                // Mã dự án
                $table->bigInteger('project_management_id')->nullable(FALSE);
                // Tiêu đề tiến độ
                $table->string('title')->nullable(FALSE)->comment('Tiêu đề Tiến độ');
                // Từ ngày tiến độ
                $table->date('from_date')->nullable()->default(NULL)->comment('Tiến độ từ ngày');
                // Đến ngày tiến độ
                $table->date('to_date')->nullable()->default(NULL)->comment('Tiến độ đến ngày');
                // Nội dung tiến độ
                $table->text('content')->nullable()->comment('Nội dung tiến độ (textarea)');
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
                $table->index('title');
                $table->index('from_date');
                $table->index('to_date');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_schedules');
    }
};
