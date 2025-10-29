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
        if(Schema::hasTable('sys_roles')) {
            return;
        }
        Schema::create('sys_roles', function (Blueprint $table) {
            $table->id()->comment('ID vai trò');
            $table->string('role_name', 255)->nullable(false)->comment('Lưu tên của vai trò');
            $table->string('role_slug', 100)->nullable(false)->comment('Lưu slug của vai trò, mỗi slug duy nhất không trùng lặp');
            $table->smallInteger('role_status')->nullable()->default(0)->comment('Lưu slug của vai trò, mỗi slug duy nhất không trùng lặp');
            // Người tạo
            $table->bigInteger('created_by')->nullable()->default(NULL)->comment('Người tạo');
            // Người sửa
            $table->bigInteger('updated_by')->nullable()->default(NULL)->comment('Người sửa');
            // Người xoá
            $table->bigInteger('deleted_by')->nullable()->default(NULL)->comment('Người xoá');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_roles_tables');
    }
};
