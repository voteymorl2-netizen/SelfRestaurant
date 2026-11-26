<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\QrCode;
use App\Models\Cart;

class MenuController extends Controller
{
    public function index($token)
    {
        // Kiểm tra mã QR và bàn ăn
        $qrCode = QrCode::with('restaurantTable')
            ->where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        // Lấy tất cả sản phẩm, kể cả sản phẩm hết món
        $categories = Category::with('products')
    ->where('is_active', true)
    ->get();

        // Lấy giỏ hàng đang hoạt động của bàn
        $cart = Cart::with('cartItems')
            ->where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->where('status', 'Active')
            ->first();

        // Tổng số lượng món trong giỏ hàng
        $cartCount = $cart
            ? $cart->cartItems->sum('quantity')
            : 0;

        return view('customer.menu.index', compact(
            'qrCode',
            'categories',
            'cartCount'
        ));
    }
}
