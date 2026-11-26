<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Hiển thị danh sách đơn hàng
     */
    public function index(Request $request)
    {
        $query = Order::with('restaurantTable');

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('id', $request->keyword)
                  ->orWhere('order_code', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Hiển thị chi tiết đơn hàng
     */
    public function show(Order $order)
    {
        $order->load([
            'restaurantTable',
            'orderItems.product',
            'statusHistories',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Admin xác nhận hoặc hủy đơn hàng
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => [
                'required',
                'in:Confirmed,Cancelled',
            ],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($request, $order) {

                // Khóa đơn hàng để tránh cập nhật đồng thời
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStatus = $lockedOrder->status;
                $newStatus = $request->status;

                // Chỉ xử lý đơn đang chờ xác nhận
                if ($oldStatus !== 'Pending') {
                    throw new \Exception(
                        'Chỉ được xác nhận hoặc hủy đơn hàng đang chờ xử lý.'
                    );
                }

                // Cập nhật trạng thái
                $lockedOrder->update([
                    'status' => $newStatus,
                ]);

                // Lưu lịch sử xử lý
                OrderStatusHistory::create([
                    'order_id' => $lockedOrder->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'changed_by' => auth()->id(),
                    'note' => $request->note,
                ]);
            });

            return back()->with(
                'success',
                $request->status === 'Confirmed'
                    ? 'Đã xác nhận đơn hàng. Chef có thể tiếp nhận chế biến.'
                    : 'Đã hủy đơn hàng thành công.'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
