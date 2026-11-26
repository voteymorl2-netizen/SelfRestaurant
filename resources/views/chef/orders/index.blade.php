
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Quản lý đơn hàng - Chef Panel</title>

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

        .topbar,
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-number {
            font-size: 27px;
            font-weight: bold;
        }

        .table th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .status-badge {
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-preparing {
            background: #fef3c7;
            color: #b45309;
        }

        .status-ready {
            background: #dcfce7;
            color: #15803d;
        }

        @media(max-width: 900px) {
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

        <a href="{{ route('chef.dashboard') }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('chef.orders.index') }}" class="active">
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

            <button type="submit" class="btn text-start text-light w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                <span>Đăng xuất</span>
            </button>
        </form>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h4 class="fw-bold mb-1">Quản lý đơn hàng</h4>
                <small class="text-muted">
                    Theo dõi và xử lý các đơn hàng trong nhà bếp
                </small>
            </div>

            <a href="{{ route('chef.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kitchen Display
            </a>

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


        <!-- STATISTICS -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-bell text-primary me-2"></i>
                        Đã xác nhận
                    </div>

                    <div class="stat-number text-primary">
                        {{ $orders->getCollection()->where('status', 'Confirmed')->count() }}
                    </div>

                    <small class="text-muted">Trong trang hiện tại</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-fire text-warning me-2"></i>
                        Đang chế biến
                    </div>

                    <div class="stat-number text-warning">
                        {{ $orders->getCollection()->where('status', 'Preparing')->count() }}
                    </div>

                    <small class="text-muted">Trong trang hiện tại</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="text-muted">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Đã hoàn thành
                    </div>

                    <div class="stat-number text-success">
                        {{ $orders->getCollection()->where('status', 'Ready')->count() }}
                    </div>

                    <small class="text-muted">Trong trang hiện tại</small>
                </div>
            </div>

        </div>


        <!-- SEARCH AND FILTER -->
        <div class="content-card">

            <form method="GET" action="{{ route('chef.orders.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6">

                        <label class="form-label fw-semibold">
                            Tìm kiếm đơn hàng
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   name="keyword"
                                   class="form-control"
                                   placeholder="Nhập mã đơn hàng..."
                                   value="{{ request('keyword') }}">
                        </div>

                    </div>

                    <div class="col-lg-4">

                        <label class="form-label fw-semibold">
                            Lọc trạng thái
                        </label>

                        <select name="status" class="form-select">

                            <option value="">Tất cả trạng thái</option>

                            <option value="Confirmed"
                                {{ request('status') === 'Confirmed' ? 'selected' : '' }}>
                                Đã xác nhận
                            </option>

                            <option value="Preparing"
                                {{ request('status') === 'Preparing' ? 'selected' : '' }}>
                                Đang chế biến
                            </option>

                            <option value="Ready"
                                {{ request('status') === 'Ready' ? 'selected' : '' }}>
                                Đã chế biến xong
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-2 d-flex gap-2">

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>
                            Tìm
                        </button>

                        <a href="{{ route('chef.orders.index') }}"
                           class="btn btn-outline-secondary"
                           title="Xóa bộ lọc">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>


        <!-- ORDER TABLE -->
        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-receipt text-primary me-2"></i>
                    Danh sách đơn hàng
                </h5>

                <span class="badge bg-primary">
                    {{ $orders->total() }} đơn hàng
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Bàn</th>
                            <th>Số món</th>
                            <th>Tổng tiền</th>
                            <th>Thời gian đặt</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            @php
                                $statusClass = [
                                    'Confirmed' => 'status-confirmed',
                                    'Preparing' => 'status-preparing',
                                    'Ready' => 'status-ready',
                                ][$order->status] ?? 'bg-secondary text-white';

                                $statusText = [
                                    'Confirmed' => 'Đã xác nhận',
                                    'Preparing' => 'Đang chế biến',
                                    'Ready' => 'Đã chế biến xong',
                                ][$order->status] ?? $order->status;
                            @endphp

                            <tr>

                                <td>
                                    <div class="fw-bold text-primary">
                                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                                    </div>
                                    <small class="text-muted">
                                        #{{ $order->id }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-grid me-1"></i>
                                        {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->order_items_count }}
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>

                                <td>
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('chef.orders.show', $order->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>
                                        Chi tiết
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox display-4 text-secondary"></i>

                                    <p class="text-muted mt-3 mb-1">
                                        Không tìm thấy đơn hàng
                                    </p>

                                    <small class="text-muted">
                                        Hãy thử thay đổi từ khóa hoặc trạng thái tìm kiếm.
                                    </small>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    Hiển thị {{ $orders->firstItem() ?? 0 }}
                    - {{ $orders->lastItem() ?? 0 }}
                    trên tổng {{ $orders->total() }} đơn hàng
                </small>

                {{ $orders->links('pagination::bootstrap-5') }}

            </div>

        </div>


        <div class="text-center text-muted small mt-4">
            SELF RESTAURANT - CHEF ORDER MANAGEMENT
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
