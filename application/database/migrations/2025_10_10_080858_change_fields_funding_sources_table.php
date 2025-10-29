<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        if(Schema::hasTable('funding_sources')) {
            if(Schema::hasColumn('funding_sources', 'created_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('created_by')->nullable()->default(NULL)->comment('Người tạo')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'updated_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('updated_by')->nullable()->default(NULL)->comment('Người sửa')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'deleted_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('deleted_by')->nullable()->default(NULL)->comment('Người xoá')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'is_active')) {
                    Schema::table('funding_sources', function (Blueprint $table) {
                        $table->dropColumn('is_active');
                    });
            }

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         if(Schema::hasTable('funding_sources')) {
            if(Schema::hasColumn('funding_sources', 'created_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('created_by')->nullable()->default(NULL)->comment('Người tạo')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'updated_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('updated_by')->nullable()->default(NULL)->comment('Người sửa')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'deleted_by')) {
                Schema::table('funding_sources', function (Blueprint $table) {
                    // Thay đổi từ nullable sang NOT NULL
                    $table->bigInteger('deleted_by')->nullable()->default(NULL)->comment('Người xoá')->change();
                });
            }
            if(Schema::hasColumn('funding_sources', 'is_active')) {
                    Schema::table('funding_sources', function (Blueprint $table) {
                        $table->dropColumn('is_active');
                    });
            }
        }
    }
};
