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
        if(Schema::hasTable('sys_permissions')) {
            return;
        }
        Schema::create('sys_permissions', function (Blueprint $table) {
            $table->id()->comment('Mã tự sinh của bảng sys permissions');
            $table->bigInteger('sys_roles_id')->nullable()->default(NULL)->comment('Lưu mã của vai  trò được phần quyền');
            $table->string('sys_permissions_name', 255)->nullable(false)->comment('Lưu tên phần quyên - Tên menu cần được phân quyên');
            $table->string('sys_permissions_slug', 100)->nullable(false)->comment('Lưu slug nhân viên');            
            $table->string('router_name', 255)->nullable(false)->comment('Lưu router name');
            $table->string('class_name', 255)->nullable(false)->comment('Lưu class name');
            $table->tinyInteger('is_active')->nullable(null)->default(0)->comment('Giá trị hiển thị');

            // Người tạo
            $table->bigInteger('created_by')->nullable()->default(NULL)->comment('Người tạo');
            // Người sửa
            $table->bigInteger('updated_by')->nullable()->default(NULL)->comment('Người sửa');
            // Người xoá
            $table->bigInteger('deleted_by')->nullable()->default(NULL)->comment('Người xoá');

            $table->timestamp('created_at')->nullable()->comment('Thời điểm tạo');
            $table->timestamp('updated_at')->nullable()->comment('Thời điểm cập nhật');
            $table->timestamp('deleted_at')->nullable()->comment('Thời điểm xóa mềm');            
            
        });
    }

      /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sys_permissions');
    }
};
