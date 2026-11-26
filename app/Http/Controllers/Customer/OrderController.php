<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\QrCode;

class OrderController extends Controller
{
    // Khách hàng xem đơn hàng của bàn
    public function index($token)
    {
        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $orders = Order::with([
                'restaurantTable',
                'orderItems',
                'statusHistories',
            ])
            ->where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact(
            'qrCode',
            'orders'
        ));
    }
}
