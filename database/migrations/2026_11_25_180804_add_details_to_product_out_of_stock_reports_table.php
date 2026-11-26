
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_out_of_stock_reports', function (Blueprint $table) {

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
        });
    }

    public function down(): void
    {
        Schema::table('product_out_of_stock_reports', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['reported_by']);
            $table->dropForeign(['processed_by']);

            $table->dropColumn([
                'product_id',
                'reported_by',
                'reason',
                'status',
                'processed_by',
                'processed_at',
            ]);
        });
    }
};
