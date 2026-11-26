
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đơn mới - Chef Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #202b3c;
            color: white;
            position: fixed;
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
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 6px;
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

        .topbar, .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            margin-bottom: 20px;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            height: 100%;
            border: 1px solid #e5e7eb;
        }

        .order-header {
            background: #64748b;
            color: white;
            padding: 16px;
        }

        .order-body {
            padding: 18px;
        }

        .status-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty-state {
            padding: 65px 20px;
            text-align: center;
            color: #94a3b8;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                text-align: center;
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
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-egg-fried"></i>
        SELF RESTAURANT
    </div>

    <div class="sidebar-title">MAIN MENU</div>

    <a href="{{ route('chef.dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('chef.orders.index') }}">
        <i class="bi bi-receipt"></i>
        <span>Đơn hàng</span>
    </a>

    <a href="{{ route('chef.orders.new') }}" class="active">
        <i class="bi bi-bell"></i>
        <span>Đơn mới</span>
    </a>

    <a href="{{ route('chef.orders.index', ['status' => 'Preparing']) }}">
        <i class="bi bi-fire"></i>
        <span>Đang chế biến</span>
    </a>

    <a href="{{ route('chef.orders.index', ['status' => 'Ready']) }}">
        <i class="bi bi-check-circle"></i>
        <span>Đã hoàn thành</span>
    </a>

    <div class="sidebar-title mt-4">ACCOUNT</div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn text-start text-light w-100">
            <i class="bi bi-box-arrow-right me-2"></i>
            <span>Đăng xuất</span>
        </button>
    </form>

</aside>


<main class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-bell text-primary me-2"></i>
                Đơn hàng mới
            </h4>

            <small class="text-muted">
                Các đơn hàng đã được Admin xác nhận và đang chờ Chef tiếp nhận
            </small>
        </div>

        <a href="{{ route('chef.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Dashboard
        </a>

    </div>


    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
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


    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5 class="fw-bold mb-1">Danh sách đơn mới</h5>
                <small class="text-muted">
                    Đơn chỉ xuất hiện sau khi Admin xác nhận
                </small>
            </div>

            <span class="badge bg-primary fs-6">
                {{ $orders->total() }} đơn mới
            </span>

        </div>

    </div>


    <div class="row g-4">

        @forelse($orders as $order)

            <div class="col-xl-4 col-md-6">

                <div class="order-card">

                    <div class="order-header d-flex justify-content-between align-items-center">

                        <div>
                            <div class="fw-bold">
                                {{ $order->order_code ?? 'ORD-'.$order->id }}
                            </div>

                            <small>
                                <i class="bi bi-grid me-1"></i>
                                Bàn: {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                            </small>
                        </div>

                        <span class="badge bg-white text-dark">
                            #{{ $order->id }}
                        </span>

                    </div>


                    < class="order-body">

                        <div class="d-flex justify-content-between mb-3">

                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </small>

                            <span class="status-badge">
                                Đơn mới
                            </span>

                        </div>


                        <div class="mb-3">

                            <div class="text-muted small mb-1">
                                Số lượng món
                            </div>

                            <div class="fw-bold">
                                {{ $order->order_items_count }} loại món
                            </div>

                        </div>


                        <div class="border-top pt-3 mb-3 d-flex justify-content-between">

                            <span class="text-muted">Tổng tiền</span>

                            <strong class="text-danger">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </strong>

                        </div>


                        
<div class="d-flex gap-2">

    {{-- Xem chi tiết --}}
    <a href="{{ route('chef.orders.show', $order->id) }}"
       class="btn btn-outline-primary btn-sm">
        <i class="bi bi-eye"></i>
        Chi tiết
    </a>

    {{-- Bắt đầu chế biến --}}
    @if($order->status === 'Confirmed')
        <form action="{{ route('chef.orders.update-status', $order->id) }}"
              method="POST"
              onsubmit="return confirm('Bạn có chắc chắn muốn bắt đầu chế biến đơn hàng này?')">
            @csrf
            @method('PATCH')

            <input type="hidden" name="status" value="Preparing">

            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-play-fill"></i>
                Bắt đầu chế biến
            </button>
        </form>
    @endif

</div>

    {{-- Xem chi tiết --}}
    <a href="{{ route('chef.orders.show', $order->id) }}"
       class="btn btn-outline-primary btn-sm">
        <i class="bi bi-eye"></i>
        Chi tiết
    </a>

    {{-- Bắt đầu chế biến --}}
    @if($order->status === 'Confirmed')
        <form action="{{ route('chef.orders.update-status', $order->id) }}"
              method="POST"
              onsubmit="return confirm('Bạn có chắc chắn muốn bắt đầu chế biến đơn hàng này?')">
            @csrf
            @method('PATCH')

            <input type="hidden" name="status" value="Preparing">

            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-play-fill"></i>
                Bắt đầu chế biến
            </button>
        </form>
    @endif



                        <form method="POST"
                              action="{{ route('chef.orders.update-status', $order->id) }}">

                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="Preparing">

                            <button type="submit" class="btn btn-warning w-100">

                                <i class="bi bi-play-fill me-1"></i>
                                Bắt đầu chế biến

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="content-card empty-state">

                    <i class="bi bi-inbox display-1"></i>

                    <h5 class="mt-3">Chưa có đơn hàng mới</h5>

                    <p class="mb-0">
                        Khi Admin xác nhận đơn hàng, đơn sẽ xuất hiện tại đây.
                    </p>

                </div>

            </div>

        @endforelse

    </div>


    <div class="mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>


    <div class="text-center text-muted small mt-4">
        SELF RESTAURANT - CHEF PANEL
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
