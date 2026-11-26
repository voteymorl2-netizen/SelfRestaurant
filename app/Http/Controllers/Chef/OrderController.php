<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductOutOfStockReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Dashboard Chef - Kitchen Display System
     */
    public function dashboard()
    {
        $orders = Order::with([
    'restaurantTable',
    'orderItems.product',
    'statusHistories',

        ])
            ->whereIn('status', [
                'Confirmed',
                'Preparing',
                'Ready',
            ])
            ->latest()
            ->get();

        $newOrders = $orders->where('status', 'Confirmed');
        $preparingOrders = $orders->where('status', 'Preparing');
        $completedOrders = $orders->where('status', 'Ready');

        $newOrderCount = $newOrders->count();
        $preparingCount = $preparingOrders->count();
        $completedCount = $completedOrders->count();

        $pendingReportCount = ProductOutOfStockReport::where(
            'reported_by',
            auth()->id()
        )->where('status', 'Pending')->count();

        return view('chef.dashboard', compact(
            'newOrders',
            'preparingOrders',
            'completedOrders',
            'newOrderCount',
            'preparingCount',
            'completedCount',
            'pendingReportCount'
        ));
    }

    /**
     * Danh sách đơn hàng Chef
     */
    public function index(Request $request)
    {
        $query = Order::with([
            'restaurantTable',
            'orderItems.product',
        ])
            ->withCount('orderItems')
            ->whereIn('status', [
                'Confirmed',
                'Preparing',
                'Ready',
            ]);

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where(function ($q) use ($keyword) {
                $q->where('order_code', 'like', "%{$keyword}%");

                if (is_numeric($keyword)) {
                    $q->orWhere('id', $keyword);
                }
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('chef.orders.index', compact('orders'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function show(Order $order)
    {
        abort_unless(
            in_array($order->status, [
                'Confirmed',
                'Preparing',
                'Ready',
            ]),
            404
        );

        $order->load([
            'restaurantTable',
            'orderItems.product',
            'statusHistories.changedBy',
        ]);

        return view('chef.orders.show', compact('order'));
    }

    /**
     * Chef cập nhật tiến độ chế biến
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Preparing,Ready'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái cập nhật không hợp lệ.',
            'note.max' => 'Ghi chú không được vượt quá 1000 ký tự.',
        ]);

        $newStatus = $validated['status'];

        $result = DB::transaction(function () use (
            $order,
            $newStatus,
            $validated
        ) {
            $currentOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $currentOrder->status;

            $allowedTransitions = [
                'Confirmed' => 'Preparing',
                'Preparing' => 'Ready',
            ];

            if (
                !isset($allowedTransitions[$oldStatus]) ||
                $allowedTransitions[$oldStatus] !== $newStatus
            ) {
                return false;
            }

            $currentOrder->update([
                'status' => $newStatus,
            ]);

            OrderStatusHistory::create([
                'order_id' => $currentOrder->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'note' => $validated['note'] ?? null,
            ]);

            return true;
        });

        if (!$result) {
            return back()->withErrors([
                'status' => 'Đơn hàng chưa được Admin xác nhận hoặc không thể chuyển trạng thái này.',
            ]);
        }

        $message = $newStatus === 'Preparing'
            ? 'Chef đã bắt đầu chế biến đơn hàng!'
            : 'Đơn hàng đã chế biến xong và sẵn sàng phục vụ!';

        return redirect()
            ->route('chef.orders.show', $order->id)
            ->with('success', $message);
    }

    /**
     * Chef báo món ăn hết hàng cho Admin
     */
   
/**
 * Chef báo cáo món ăn hết hàng cho Admin
 */
public function reportOutOfStock(Request $request, Product $product)
{
    $validated = $request->validate([
        'reason' => ['required', 'string', 'max:1000'],
    ], [
        'reason.required' => 'Vui lòng nhập lý do hết món.',
        'reason.max' => 'Lý do không được vượt quá 1000 ký tự.',
    ]);

    try {
        $result = DB::transaction(function () use ($product, $validated) {

            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedProduct->is_available) {
                return 'unavailable';
            }

            $pendingReport = ProductOutOfStockReport::where(
                'product_id',
                $lockedProduct->id
            )
                ->where('status', 'Pending')
                ->exists();

            if ($pendingReport) {
                return 'pending';
            }

            ProductOutOfStockReport::create([
                'product_id' => $lockedProduct->id,
                'reported_by' => auth()->id(),
                'reason' => $validated['reason'],
                'status' => 'Pending',
            ]);

            // Không cập nhật is_available ở đây.
            // Chỉ Admin mới được xác nhận hết món.

            return 'success';
        });

        if ($result === 'unavailable') {
            return back()->with('info', 'Món ăn này đã được đánh dấu hết món.');
        }

        if ($result === 'pending') {
            return back()->with('info', 'Món ăn này đã có báo cáo đang chờ Admin xử lý.');
        }

        return back()->with(
            'success',
            'Đã gửi báo cáo hết món đến Admin thành công. Vui lòng chờ xác nhận.'
        );

    } catch (\Throwable $e) {
        report($e);

        return back()->with(
            'error',
            'Không thể gửi báo cáo. Vui lòng thử lại.'
        );
    }
}

            // Danh sách đơn mới đã được Admin xác nhận
public function newOrders()
{
    $orders = Order::with('restaurantTable')
        ->withCount('orderItems')
        ->where('status', 'Confirmed')
        ->latest()
        ->paginate(10);

    return view('chef.orders.new', compact('orders'));
}
}
