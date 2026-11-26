<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductOutOfStockReport;
use Illuminate\Support\Facades\DB;

class ProductOutOfStockReportController extends Controller
{
    /**
     * Danh sách báo cáo hết món
     */
    public function index()
    {
        $reports = ProductOutOfStockReport::with([
            'product',
            'reporter',
            'processor',
        ])
            ->latest()
            ->paginate(10);

        return view('admin.out_of_stock_reports.index', compact('reports'));
    }

    /**
     * Admin xác nhận món hết hàng
     */
    public function notifyCustomer(ProductOutOfStockReport $report)
    {
        try {
            DB::transaction(function () use ($report) {

                $lockedReport = ProductOutOfStockReport::whereKey($report->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedReport->status !== 'Pending') {
                    throw new \Exception('Báo cáo này đã được xử lý.');
                }

                $product = \App\Models\Product::whereKey($lockedReport->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Chỉ Admin xác nhận mới chuyển món thành hết hàng
                $product->update([
                    'is_available' => false,
                ]);

                $lockedReport->update([
                    'status' => 'Notified',
                    'processed_by' => auth()->id(),
                    'processed_at' => now(),
                ]);
            });

            return back()->with(
                'success',
                'Đã xác nhận hết món. Khách hàng sẽ nhìn thấy thông báo HẾT MÓN.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Admin từ chối báo cáo
     */
    public function reject(ProductOutOfStockReport $report)
    {
        if ($report->status !== 'Pending') {
            return back()->with('error', 'Báo cáo này đã được xử lý.');
        }

        $report->update([
            'status' => 'Rejected',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Đã từ chối báo cáo hết món.');
    }
}
