<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('expenditure_items')) return;

        Schema::create('expenditure_items', function (Blueprint $table) {
            $table->id();
            // I. Thông tin người lập khoản mục chi
            $table->string('creator_name');
            $table->date('created_date');

            // II. Thông tin chung
            $table->string('item_name');
            $table->string('item_code');
            $table->enum('item_type', [
                'chi_phi_xay_dung',
                'chi_phi_thiet_bi',
                'chi_phi_quan_ly_du_an',
                'chi_phi_tu_van_dau_tu_xay_dung',
                'chi_phi_khac',
            ]);
            $table->unsignedBigInteger('project_id')->nullable();
            $table->foreign('project_id')
                ->references('id')->on('project_management')
                ->onDelete('set null');

            $table->enum('execution_unit', ['investor', 'contractor']);

            $table->unsignedBigInteger('investor_id')->nullable();
            $table->foreign('investor_id')
                ->references('id')->on('project_owner')
                ->onDelete('set null');

            $table->unsignedBigInteger('contractor_id')->nullable();
            $table->foreign('contractor_id')
                ->references('id')->on('bid_package_management')
                ->onDelete('set null');

            // III. Thông tin kỹ thuật và khối lượng
            $table->text('description')->nullable();
            $table->decimal('work_volume', 15, 2)->nullable();
            $table->string('unit')->nullable();
            $table->text('usage_standard')->nullable();

            // IV. Chi phí dự toán
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('direct_cost', 15, 2)->default(0);
            $table->decimal('indirect_cost', 15, 2)->default(0);
            $table->decimal('reserve_cost', 15, 2)->default(0);
            $table->decimal('total_estimate', 15, 2)->default(0);
            $table->enum('cost_method', [
                'dinh_muc_don_gia',
                'du_toan_chi_tiet',
                'ty_le_phan_tram',
                'khac',
            ]);
            $table->text('other_method_detail')->nullable();

            // V. Tài liệu & cam kết
            $table->boolean('is_confirmed')->default(false);

            // Metadata
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenditure_items');
    }
};
