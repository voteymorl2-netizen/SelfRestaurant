
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chi tiết đơn hàng - Chef Panel</title>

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

        .info-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .info-value {
            font-weight: 600;
            color: #1e293b;
        }

        .product-image {
            width: 55px;
            height: 55px;
            border-radius: 8px;
            object-fit: cover;
        }

        .table th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
        }

        .status-badge {
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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
                <h4 class="fw-bold mb-1">Chi tiết đơn hàng</h4>
                <small class="text-muted">
                    Kiểm tra món ăn và tiến độ chế biến
                </small>
            </div>

            <a href="{{ route('chef.dashboard') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Quay lại Kitchen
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

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        <!-- ORDER INFORMATION -->
        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">
                        Đơn hàng #{{ $order->order_code ?? $order->id }}
                    </h5>

                    <small class="text-muted">
                        Mã đơn: {{ $order->id }}
                    </small>
                </div>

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

                <span class="status-badge {{ $statusClass }}">
                    {{ $statusText }}
                </span>

            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="info-label">Mã đơn hàng</div>
                    <div class="info-value">
                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Bàn ăn</div>
                    <div class="info-value">
                        {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Thời gian đặt</div>
                    <div class="info-value">
                        {{ $order->created_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-label">Trạng thái</div>
                    <div class="info-value">
                        {{ $statusText }}
                    </div>
                </div>

            </div>

        </div>


        <!-- PRODUCT LIST -->
        <div class="content-card">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-basket me-2 text-primary"></i>
                Danh sách món ăn
            </h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Món ăn</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Đơn giá</th>
                            <th class="text-end">Thành tiền</th>
                            <th class="text-center">Báo hết món</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($order->orderItems as $item)

                            <tr>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        @if($item->product && $item->product->image)
                                            <img
                                                src="{{ asset('storage/'.$item->product->image) }}"
                                                class="product-image"
                                                alt="{{ $item->product_name }}"
                                            >
                                        @else
                                            <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-egg-fried text-secondary fs-4"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="fw-semibold">
                                                {{ $item->product_name ?? $item->product->name ?? 'Món ăn' }}
                                            </div>

                                            @if($item->product)
                                                <small class="text-muted">
                                                    ID: {{ $item->product->id }}
                                                </small>
                                            @endif
                                        </div>

                                    </div>
                                </td>

                                <td class="text-center fw-semibold">
                                    ×{{ $item->quantity }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($item->unit_price, 0, ',', '.') }} đ
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($item->subtotal, 0, ',', '.') }} đ
                                </td>

                                <td class="text-center">

                                    @if($item->product && $item->product->is_available)

                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#reportModal{{ $item->product->id }}">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            Báo hết
                                        </button>

                                    @elseif($item->product)

                                        <span class="badge bg-danger">
                                            Hết món
                                        </span>

                                    @else

                                        <span class="text-muted small">Không có sản phẩm</span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Không có món ăn trong đơn hàng.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="text-end mt-3">
                <div class="text-muted">Tổng tiền đơn hàng</div>
                <h4 class="text-danger fw-bold">
                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                </h4>
            </div>

        </div>


        <!-- CUSTOMER NOTE -->
        <div class="content-card">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-chat-left-text me-2 text-primary"></i>
                Ghi chú của khách hàng
            </h5>

            @if($order->notes)
                <div class="bg-light rounded p-3">
                    {{ $order->notes }}
                </div>
            @else
                <div class="text-muted">
                    Khách hàng không có ghi chú.
                </div>
            @endif

        </div>


        <!-- CHEF ACTIONS -->
        <div class="content-card">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-gear me-2 text-primary"></i>
                Cập nhật tiến độ chế biến
            </h5>

            @if($order->status === 'Confirmed')

                <p class="text-muted">
                    Đơn hàng đã được Admin xác nhận. Chef có thể bắt đầu chế biến.
                </p>

                <form method="POST"
                      action="{{ route('chef.orders.update-status', $order->id) }}">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="Preparing">

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-play-fill me-1"></i>
                        Bắt đầu chế biến
                    </button>
                </form>

            @elseif($order->status === 'Preparing')

                <p class="text-muted">
                    Đơn hàng đang được chế biến. Khi hoàn thành, Chef hãy cập nhật trạng thái.
                </p>

                <form method="POST"
                      action="{{ route('chef.orders.update-status', $order->id) }}">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="Ready">

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Hoàn thành món
                    </button>
                </form>

            @elseif($order->status === 'Ready')

                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Chef đã hoàn thành đơn hàng. Đơn đang chờ Staff phục vụ khách.
                </div>

            @endif

        </div>


        <!-- ORDER HISTORY -->
        <div class="content-card">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Lịch sử xử lý đơn hàng
            </h5>

            @forelse($order->statusHistories->sortByDesc('created_at') as $history)

                <div class="border-start border-3 border-primary ps-3 pb-4 mb-2">

                    <div class="fw-semibold">
                        {{ $history->old_status ?? 'Mới tạo' }}
                        <i class="bi bi-arrow-right mx-2"></i>
                        {{ $history->new_status }}
                    </div>

                    <small class="text-muted">
                        {{ $history->created_at?->format('d/m/Y H:i:s') }}
                    </small>

                    <div class="small mt-1">
                        Người xử lý:
                        {{ $history->changedBy->name ?? 'Hệ thống' }}
                    </div>

                    @if($history->note)
                        <div class="small text-secondary mt-1">
                            Ghi chú: {{ $history->note }}
                        </div>
                    @endif

                </div>

            @empty

                <div class="text-muted">
                    Chưa có lịch sử xử lý đơn hàng.
                </div>

            @endforelse

        </div>


        <div class="text-center text-muted small mb-4">
            SELF RESTAURANT - CHEF PANEL
        </div>

    </main>


    <!-- REPORT OUT OF STOCK MODALS -->
    @foreach($order->orderItems as $item)

        @if($item->product && $item->product->is_available)

            <div class="modal fade"
                 id="reportModal{{ $item->product->id }}"
                 tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <form method="POST"
                              action="{{ route('chef.products.out-of-stock', $item->product->id) }}">

                            @csrf
                            @method('PATCH')

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                                    Báo món hết
                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Tên món
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           value="{{ $item->product_name ?? $item->product->name }}"
                                           disabled>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Lý do hết món
                                    </label>

                                    <textarea name="reason"
                                              class="form-control"
                                              rows="4"
                                              maxlength="1000"
                                              required
                                              placeholder="Ví dụ: Nguyên liệu đã hết, chưa nhập thêm được..."></textarea>
                                </div>

                                <div class="alert alert-info small mb-0">
                                    Báo cáo sẽ được gửi đến Admin. Món ăn chỉ ngừng bán sau khi Admin xác nhận.
                                </div>

                            </div>

                            <div class="modal-footer">

                                <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    Hủy
                                </button>

                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-send me-1"></i>
                                    Gửi báo cáo
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        @endif

    @endforeach


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
