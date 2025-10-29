<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenditure_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expenditure_item_id')
                ->constrained('expenditure_items')
                ->onDelete('cascade');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
        });

        Schema::create('expenditure_proof_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expenditure_item_id')
                ->constrained('expenditure_items')
                ->onDelete('cascade');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenditure_files');
        Schema::dropIfExists('expenditure_proof_files');
    }
};
