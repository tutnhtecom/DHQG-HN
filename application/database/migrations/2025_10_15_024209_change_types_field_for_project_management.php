<?php

use App\Models\ProjectManagement;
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
        $data_type = array_keys(ProjectManagement::LAND_TYPE);
        if (Schema::hasTable('project_management') && Schema::hasColumn('project_management', 'land_usage_type')) {
            Schema::table('project_management', function (Blueprint $table) use($data_type) {
                // Thay đổi từ nullable sang NOT NULL                
                $table->enum('land_usage_type', $data_type)->nullable()->default('giao_dat_co_thu_tien_su_dung_dat')->comment('Hình thức sử dụng đất')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $data_type = [
            'giao_dat_co_thu_tien_su_dung_dat',
            'giao_dat_khong_thu_tien_su_dung_dat',
            'thue_dat_tra_tien_hang_nam',
            'thue_dat_tra_tien_mot_lan_cho_ca_thoi_gian_thue'
        ];
        if (Schema::hasTable('project_management') && Schema::hasColumn('project_management', 'land_usage_type')) {
            Schema::table('project_management', function (Blueprint $table) use($data_type) {
                // Thay đổi từ nullable sang NOT NULL                
                $table->enum('land_usage_type', $data_type)->nullable()->default('giao_dat_co_thu_tien_su_dung_dat')->comment('Hình thức sử dụng đất')->change();
            });
        }
    }
};
