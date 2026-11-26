
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ProductOutOfStockReportController;

// Customer Controllers
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;

// Chef Controller
use App\Http\Controllers\Chef\OrderController as ChefOrderController;


// Trang chủ
Route::get('/', function () {
    return redirect()->route('login');
});


// Đăng nhập
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

});


// Các route yêu cầu đăng nhập
Route::middleware('auth')->group(function () {

    // Đăng xuất
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ADMIN
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:Admin')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

            // Quản lý danh mục
            Route::resource('categories', CategoryController::class);

            // Quản lý sản phẩm
            Route::resource('products', ProductController::class);

            // Quản lý báo cáo hết món
            Route::get('/out-of-stock-reports', [
                ProductOutOfStockReportController::class,
                'index'
            ])->name('out-of-stock-reports.index');

            Route::patch('/out-of-stock-reports/{report}/notify', [
                ProductOutOfStockReportController::class,
                'notify'
            ])->name('out-of-stock-reports.notify');

            Route::patch('/out-of-stock-reports/{report}/reject', [
                ProductOutOfStockReportController::class,
                'reject'
            ])->name('out-of-stock-reports.reject');

            // Quản lý bàn ăn
            Route::resource('restaurant-tables', RestaurantTableController::class);

            // Quản lý đơn hàng
            Route::resource('orders', OrderController::class)
                ->only(['index', 'show']);

            Route::patch('/orders/{order}/status', [
                OrderController::class,
                'updateStatus'
            ])->name('orders.update-status');

            // Quản lý nhân viên
            Route::get('/employees', [EmployeeController::class, 'index'])
                ->name('employees.index');

            Route::get('/employees/create', [EmployeeController::class, 'create'])
                ->name('employees.create');

            Route::post('/employees', [EmployeeController::class, 'store'])
                ->name('employees.store');

            Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
                ->name('employees.edit');

            Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
                ->name('employees.update');

            Route::patch('/employees/{id}/toggle-status', [
                EmployeeController::class,
                'toggleStatus'
            ])->name('employees.toggle-status');

        });


    // STAFF
    Route::prefix('staff')
        ->name('staff.')
        ->middleware('role:Staff')
        ->group(function () {

            Route::get('/dashboard', function () {
                return view('staff.dashboard');
            })->name('dashboard');

        });


    // CHEF
    Route::prefix('chef')
        ->name('chef.')
        ->middleware('role:Chef')
        ->group(function () {

            // Dashboard Chef
            Route::get('/dashboard', [
            ChefOrderController::class, 'dashboard'
            ])->name('dashboard');

            // Danh sách đơn hàng
            Route::get('/orders', [ChefOrderController::class, 'index'])
                ->name('orders.index');

            // Chi tiết đơn hàng
            Route::get('/orders/{order}', [ChefOrderController::class, 'show'])
                ->name('orders.show');

            // Cập nhật trạng thái đơn hàng
            Route::patch('/orders/{order}/status', [
                ChefOrderController::class,
                'updateStatus'
            ])->name('orders.update-status');
            // Danh sách đơn mới
            Route::get('/new-orders', [ChefOrderController::class, 'newOrders'])
            ->name('orders.new');

            // Chef báo hết món cho Admin
            Route::patch('/products/{product}/out-of-stock', [
                ChefOrderController::class,
                'reportOutOfStock'
            ])->name('products.out-of-stock');

        });

});


// CUSTOMER - MENU QR CODE

// Hiển thị menu
Route::get('/menu/{token}', [MenuController::class, 'index'])
    ->name('customer.menu');

// Thêm món vào giỏ hàng
Route::post('/menu/{token}/cart/add', [CartController::class, 'add'])
    ->name('customer.cart.add');

// Xem giỏ hàng
Route::get('/menu/{token}/cart', [CartController::class, 'index'])
    ->name('customer.cart.index');

// Tăng số lượng món
Route::post('/menu/{token}/cart/{itemId}/increase', [
    CartController::class,
    'increase'
])->name('customer.cart.increase');

// Giảm số lượng món
Route::post('/menu/{token}/cart/{itemId}/decrease', [
    CartController::class,
    'decrease'
])->name('customer.cart.decrease');

// Thanh toán
Route::post('/menu/{token}/cart/checkout', [
    CartController::class,
    'checkout'
])->name('customer.cart.checkout');

// Khách hàng xem đơn hàng
Route::get('/menu/{token}/orders', [
    CustomerOrderController::class,
    'index'
])->name('customer.orders.index');
