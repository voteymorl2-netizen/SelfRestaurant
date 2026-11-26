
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
        Schema::create('product_out_of_stock_reports', function (Blueprint $table) {
            $table->id();

            // Sản phẩm được báo hết
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Chef gửi báo cáo
            $table->foreignId('reported_by')
                ->constrained('users')
                ->cascadeOnDelete();

            // Lý do hết món
            $table->text('reason');

            // Trạng thái báo cáo
            $table->string('status')->default('Pending');

            // Admin xử lý báo cáo
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Thời gian Admin xử lý
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_out_of_stock_reports');
    }
};
