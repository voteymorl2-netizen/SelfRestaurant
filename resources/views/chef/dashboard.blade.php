
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chef Panel - SelfRestaurant</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #202b3c;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            padding: 5px 12px 30px;
        }

        .sidebar-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            margin: 15px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 6px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #34445b;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 245px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 16px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 20px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            margin-top: 8px;
        }

        .kitchen-column {
            background: #e9edf3;
            border-radius: 12px;
            padding: 13px;
            min-height: 350px;
            height: 100%;
        }

        .column-heading {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 2px 7px rgba(0,0,0,.06);
        }

        .order-header {
            padding: 13px;
            color: white;
            font-weight: bold;
        }

        .header-new {
            background: #64748b;
        }

        .header-preparing {
            background: #e9a23b;
        }

        .header-ready {
            background: #39934c;
        }

        .order-body {
            padding: 15px;
        }

        .order-item {
            padding: 9px 0;
            border-bottom: 1px dashed #e5e7eb;
            font-size: 14px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .empty-state {
            text-align: center;
            color: #94a3b8;
            padding: 45px 10px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                text-align: center;
                padding: 10px 0 25px;
            }

            .brand i {
                font-size: 25px;
            }

            .sidebar-title,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                margin: 0;
                font-size: 19px;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-egg-fried"></i>
            SELF RESTAURANT
        </div>

        <div class="sidebar-title">MAIN MENU</div>

        <a href="{{ route('chef.dashboard') }}" class="active">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('chef.orders.index') }}">
            <i class="bi bi-receipt"></i>
            <span>Đơn hàng</span>
        </a>

        <a href="{{ route('chef.dashboard') }}#new-orders">
            <i class="bi bi-bell"></i>
            <span>Đơn mới</span>
        </a>

        <a href="{{ route('chef.dashboard') }}#preparing-orders">
            <i class="bi bi-fire"></i>
            <span>Đang chế biến</span>
        </a>

        <a href="{{ route('chef.dashboard') }}#ready-orders">
            <i class="bi bi-check-circle"></i>
            <span>Đã hoàn thành</span>
        </a>

        <div class="sidebar-title mt-4">ACCOUNT</div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="btn text-start text-light w-100"
                style="padding:12px 14px">
                <i class="bi bi-box-arrow-right me-2"></i>
                <span>Đăng xuất</span>
            </button>
        </form>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h4 class="fw-bold mb-1">Kitchen Display System</h4>
                <small class="text-muted">
                    Quản lý và theo dõi đơn hàng nhà bếp
                </small>
            </div>

            <div class="text-end">
                <div class="fw-semibold">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ auth()->user()->name }}
                </div>
                <small class="text-success">Chef đang hoạt động</small>
            </div>
        </div>


        <!-- ALERT -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        <!-- STATISTICS -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-bell text-primary me-2"></i>
                        New Order
                    </div>
                    <div class="stat-number text-primary">
                        {{ $newOrderCount }}
                    </div>
                    <small class="text-muted">Đơn chờ Chef tiếp nhận</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-fire text-warning me-2"></i>
                        In Kitchen
                    </div>
                    <div class="stat-number text-warning">
                        {{ $preparingCount }}
                    </div>
                    <small class="text-muted">Đơn đang chế biến</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Completed
                    </div>
                    <div class="stat-number text-success">
                        {{ $completedCount }}
                    </div>
                    <small class="text-muted">Đơn đã nấu xong, chờ Staff</small>
                </div>
            </div>

        </div>


        <!-- KITCHEN BOARD -->
        <div class="row g-3">

            <!-- NEW ORDERS -->
            <div class="col-xl-4 col-md-6" id="new-orders">

                <div class="kitchen-column">

                    <div class="column-heading">
                        <span>
                            <i class="bi bi-bell text-primary me-2"></i>
                            NEW ORDER
                        </span>

                        <span class="badge bg-primary">
                            {{ $newOrderCount }}
                        </span>
                    </div>

                    @forelse($newOrders as $order)

                        <div class="order-card">

                            <div class="order-header header-new">
                                <div class="d-flex justify-content-between">
                                    <span>
                                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                                    </span>
                                    <span>
                                        #{{ $order->id }}
                                    </span>
                                </div>

                                <small>
                                    Bàn:
                                    {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                                </small>
                            </div>

                            <div class="order-body">

                                <div class="d-flex justify-content-between text-muted small mb-2">
    <span>Thời gian đặt</span>
    <span>{{ $order->created_at?->format('d/m H:i') }}</span>
</div>

@php
    $preparingHistory = $order->statusHistories
        ->where('new_status', 'Preparing')
        ->sortByDesc('created_at')
        ->first();

    $startedAt = $preparingHistory?->created_at?->timestamp;
@endphp

<div class="bg-light rounded p-2 mb-2 d-flex justify-content-between align-items-center">
    <span class="small text-muted">
        <i class="bi bi-stopwatch me-1"></i>
        Thời gian chế biến
    </span>

    @if($startedAt)
        <strong class="text-warning cooking-timer"
                data-start-time="{{ $startedAt }}">
            00:00:00
        </strong>
    @else
        <span class="small text-muted">Chưa có thời gian bắt đầu</span>
    @endif
</div>

                                @foreach($order->orderItems as $item)
                                    <div class="order-item d-flex justify-content-between">
                                        <span>
                                            <i class="bi bi-square-fill text-success me-1"
                                               style="font-size:7px"></i>
                                            {{ $item->product_name ?? $item->product->name ?? 'Món ăn' }}
                                        </span>

                                        <strong>×{{ $item->quantity }}</strong>
                                    </div>
                                @endforeach

                                @if($order->notes)
                                    <div class="small text-secondary bg-light p-2 mt-2 rounded">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        {{ $order->notes }}
                                    </div>
                                @endif

                                <a href="{{ route('chef.orders.show', $order->id) }}"
                                   class="btn btn-outline-primary btn-sm w-100 mt-3">
                                    <i class="bi bi-eye me-1"></i>
                                    Xem chi tiết
                                </a>

                                <form method="POST"
                                      action="{{ route('chef.orders.update-status', $order->id) }}"
                                      class="mt-2">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Preparing">

                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="bi bi-play-fill me-1"></i>
                                        Bắt đầu chế biến
                                    </button>
                                </form>

                            </div>
                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="bi bi-inbox display-5"></i>
                            <p class="mt-2 mb-0">Chưa có đơn hàng mới</p>
                        </div>

                    @endforelse

                </div>
            </div>


            <!-- PREPARING ORDERS -->
            <div class="col-xl-4 col-md-6" id="preparing-orders">

                <div class="kitchen-column">

                    <div class="column-heading">
                        <span>
                            <i class="bi bi-fire text-warning me-2"></i>
                            IN KITCHEN
                        </span>

                        <span class="badge bg-warning text-dark">
                            {{ $preparingCount }}
                        </span>
                    </div>

                    @forelse($preparingOrders as $order)

                        <div class="order-card">

                            <div class="order-header header-preparing">
                                <div class="d-flex justify-content-between">
                                    <span>
                                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                                    </span>
                                    <span>#{{ $order->id }}</span>
                                </div>

                                <small>
                                    Bàn:
                                    {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                                </small>
                            </div>

                            <div class="order-body">

                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span>Thời gian đặt</span>
                                    <span>{{ $order->created_at?->format('d/m H:i') }}</span>
                                </div>

                                @foreach($order->orderItems as $item)
                                    <div class="order-item d-flex justify-content-between">
                                        <span>
                                            <i class="bi bi-square-fill text-success me-1"
                                               style="font-size:7px"></i>
                                            {{ $item->product_name ?? $item->product->name ?? 'Món ăn' }}
                                        </span>

                                        <strong>×{{ $item->quantity }}</strong>
                                    </div>
                                @endforeach

                                @if($order->notes)
                                    <div class="small text-secondary bg-light p-2 mt-2 rounded">
                                        <i class="bi bi-chat-left-text me-1"></i>
                                        {{ $order->notes }}
                                    </div>
                                @endif

                                <a href="{{ route('chef.orders.show', $order->id) }}"
                                   class="btn btn-outline-secondary btn-sm w-100 mt-3">
                                    <i class="bi bi-eye me-1"></i>
                                    Xem chi tiết
                                </a>

                                <form method="POST"
                                      action="{{ route('chef.orders.update-status', $order->id) }}"
                                      class="mt-2">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Ready">

                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Hoàn thành món
                                    </button>
                                </form>

                            </div>
                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="bi bi-fire display-5"></i>
                            <p class="mt-2 mb-0">Không có đơn đang chế biến</p>
                        </div>

                    @endforelse

                </div>
            </div>


            <!-- READY ORDERS -->
            <div class="col-xl-4 col-md-6" id="ready-orders">

                <div class="kitchen-column">

                    <div class="column-heading">
                        <span>
                            <i class="bi bi-check-circle text-success me-2"></i>
                            COMPLETED
                        </span>

                        <span class="badge bg-success">
                            {{ $completedCount }}
                        </span>
                    </div>

                    @forelse($completedOrders as $order)

                        <div class="order-card">

                            <div class="order-header header-ready">
                                <div class="d-flex justify-content-between">
                                    <span>
                                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                                    </span>
                                    <span>#{{ $order->id }}</span>
                                </div>

                                <small>
                                    Bàn:
                                    {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                                </small>
                            </div>

                            <div class="order-body">

                                <div class="text-success small fw-semibold mb-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Đã chế biến xong - Chờ Staff phục vụ
                                </div>

                                @foreach($order->orderItems as $item)
                                    <div class="order-item d-flex justify-content-between">
                                        <span>
                                            {{ $item->product_name ?? $item->product->name ?? 'Món ăn' }}
                                        </span>

                                        <strong>×{{ $item->quantity }}</strong>
                                    </div>
                                @endforeach

                                <a href="{{ route('chef.orders.show', $order->id) }}"
                                   class="btn btn-outline-success btn-sm w-100 mt-3">
                                    <i class="bi bi-eye me-1"></i>
                                    Xem chi tiết
                                </a>

                            </div>
                        </div>

                    @empty

                        <div class="empty-state">
                            <i class="bi bi-check-circle display-5"></i>
                            <p class="mt-2 mb-0">Chưa có đơn hoàn thành</p>
                        </div>

                    @endforelse

                </div>
            </div>

        </div>

        <div class="text-center text-muted small mt-4">
            SELF RESTAURANT - CHEF KITCHEN DISPLAY SYSTEM
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Đồng hồ đếm thời gian chế biến
    function updateCookingTimers() {
        const timers = document.querySelectorAll('.cooking-timer');

        timers.forEach(timer => {
            const startTime = Number(timer.dataset.startTime);

            if (!startTime) {
                return;
            }

            const now = Math.floor(Date.now() / 1000);
            const elapsed = Math.max(0, now - startTime);

            const hours = Math.floor(elapsed / 3600);
            const minutes = Math.floor((elapsed % 3600) / 60);
            const seconds = elapsed % 60;

            timer.textContent =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            // Đổi màu khi chế biến từ 20 phút trở lên
            if (elapsed >= 20 * 60) {
                timer.classList.remove('text-warning');
                timer.classList.add('text-danger');
            } else {
                timer.classList.remove('text-danger');
                timer.classList.add('text-warning');
            }
        });
    }

    // Cập nhật đồng hồ mỗi giây
    updateCookingTimers();
    setInterval(updateCookingTimers, 1000);

    // Tự động tải lại dữ liệu sau 30 giây
    setTimeout(function () {
        window.location.reload();
    }, 30000);
</script>
</body>
</html>
