<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Hiển thị giỏ hàng
    public function index($token)
    {
        $qrCode = QrCode::with('restaurantTable')
            ->where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $cart = Cart::with('cartItems.product')
            ->where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->where('status', 'Active')
            ->first();

        $total = 0;

        if ($cart) {
            foreach ($cart->cartItems as $item) {
                $total += $item->unit_price * $item->quantity;
            }
        }

        return view('customer.cart.index', compact(
            'qrCode',
            'cart',
            'total'
        ));
    }

    // Thêm món vào giỏ hàng
    public function add(Request $request, $token)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $quantity = $request->input('quantity', 1);

        // Kiểm tra và thêm món trong transaction
        $added = DB::transaction(function () use (
            $qrCode,
            $request,
            $quantity
        ) {
            $product = Product::where('id', $request->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product || !$product->is_available) {
                return false;
            }

            $cart = Cart::firstOrCreate(
                [
                    'restaurant_table_id' => $qrCode->restaurant_table_id,
                    'status' => 'Active',
                ],
                [
                    'session_id' => session()->getId(),
                ]
            );

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
            }

            return true;
        });

        if (!$added) {
            return back()->with(
                'error',
                'Món ăn này hiện đã hết. Vui lòng chọn món khác!'
            );
        }

        return back()->with('success', 'Đã thêm món vào giỏ hàng!');
    }

    // Giảm số lượng món trong giỏ hàng
    public function decrease($token, $itemId)
    {
        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $cart = Cart::where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->where('status', 'Active')
            ->firstOrFail();

        $cartItem = CartItem::where('id', $itemId)
            ->where('cart_id', $cart->id)
            ->firstOrFail();

        if ($cartItem->quantity <= 1) {
            $cartItem->delete();
        } else {
            $cartItem->decrement('quantity');
        }

        return redirect()
            ->route('customer.cart.index', $token)
            ->with('success', 'Đã cập nhật số lượng món!');
    }

    // Tăng số lượng món trong giỏ hàng
    public function increase($token, $itemId)
    {
        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $cart = Cart::where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->where('status', 'Active')
            ->firstOrFail();

        $cartItem = CartItem::where('id', $itemId)
            ->where('cart_id', $cart->id)
            ->firstOrFail();

        // Không cho tăng số lượng nếu món đã hết
        $product = Product::find($cartItem->product_id);

        if (!$product || !$product->is_available) {
            return redirect()
                ->route('customer.cart.index', $token)
                ->with('error', 'Món ' . ($product->name ?? '') . ' đã hết. Bạn không thể tăng số lượng!');
        }

        $cartItem->increment('quantity');

        return redirect()
            ->route('customer.cart.index', $token)
            ->with('success', 'Đã tăng số lượng món!');
    }

    // Xác nhận đặt hàng
    public function checkout(Request $request, $token)
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $qrCode = QrCode::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $cart = Cart::where('restaurant_table_id', $qrCode->restaurant_table_id)
            ->where('status', 'Active')
            ->first();

        if (!$cart) {
            return back()->with('error', 'Giỏ hàng đang trống!');
        }

        // Kiểm tra lại tất cả sản phẩm trước khi thanh toán
        $result = DB::transaction(function () use (
            $cart,
            $qrCode,
            $request
        ) {
            $lockedCart = Cart::where('id', $cart->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedCart) {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy giỏ hàng.',
                ];
            }

            $cartItems = CartItem::where('cart_id', $lockedCart->id)
                ->get();

            if ($cartItems->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'Giỏ hàng đang trống!',
                ];
            }

            $total = 0;
            $products = [];

            // Kiểm tra trạng thái từng sản phẩm
            foreach ($cartItems as $item) {
                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_available) {
                    return [
                        'success' => false,
                        'message' => 'Món "' . ($product->name ?? 'Không xác định')
                            . '" đã hết. Vui lòng xóa món này khỏi giỏ hàng trước khi thanh toán!',
                    ];
                }

                $products[$item->id] = $product;

                $total += $item->unit_price * $item->quantity;
            }

            // Tạo đơn hàng
            $order = Order::create([
                'restaurant_table_id' => $qrCode->restaurant_table_id,
                'order_code' => 'ORD-' . strtoupper(uniqid()),
                'status' => 'Pending',
                'total_amount' => $total,
                'notes' => $request->notes,
            ]);

            // Lưu chi tiết đơn hàng
            foreach ($cartItems as $item) {
                $product = $products[$item->id];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $product->name,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->unit_price * $item->quantity,
                ]);
            }

            // Ghi lịch sử trạng thái ban đầu
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => null,
                'new_status' => 'Pending',
                'changed_by' => null,
                'note' => 'Khách hàng xác nhận đặt món',
            ]);

            // Xóa món khỏi giỏ sau khi đặt hàng thành công
            $lockedCart->cartItems()->delete();

            return [
                'success' => true,
                'message' => 'Đặt hàng thành công!',
            ];
        });

        if (!$result['success']) {
            return redirect()
                ->route('customer.cart.index', $token)
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('customer.cart.index', $token)
            ->with('success', 'Đặt hàng thành công! Đơn hàng đang chờ xác nhận.');
    }
}
