
@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')

<div class="container-fluid py-4">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Chi tiết đơn hàng</h3>
            <p class="text-muted mb-0">
                Xem thông tin và xử lý đơn hàng
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $statusLabels = [
            'Pending' => 'Chờ xác nhận',
            'Confirmed' => 'Đã xác nhận',
            'Preparing' => 'Đang chế biến',
            'Ready' => 'Sẵn sàng phục vụ',
            'Completed' => 'Hoàn thành',
            'Cancelled' => 'Đã hủy',
        ];

        $statusClasses = [
            'Pending' => 'bg-warning text-dark',
            'Confirmed' => 'bg-primary',
            'Preparing' => 'bg-warning text-dark',
            'Ready' => 'bg-info text-dark',
            'Completed' => 'bg-success',
            'Cancelled' => 'bg-danger',
        ];

        $currentStatus = $order->status;
    @endphp

    <div class="row g-4">

        {{-- THÔNG TIN ĐƠN HÀNG --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-receipt me-2 text-primary"></i>
                        Thông tin đơn hàng
                    </h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <strong>Mã đơn:</strong>
                        <span class="text-primary">
                            {{ $order->order_code ?? 'ORD-'.$order->id }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <strong>Bàn ăn:</strong>
                        {{ $order->restaurantTable->table_number ?? 'Mang đi' }}
                    </div>

                    <div class="mb-3">
                        <strong>Trạng thái:</strong>
                        <span class="badge {{ $statusClasses[$currentStatus] ?? 'bg-secondary' }}">
                            {{ $statusLabels[$currentStatus] ?? $currentStatus }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <strong>Ngày tạo:</strong>
                        {{ $order->created_at?->format('d/m/Y H:i') }}
                    </div>

                    <div class="mb-3">
                        <strong>Tổng tiền:</strong>
                        <h4 class="text-danger fw-bold mt-2">
                            {{ number_format($order->total_amount, 0, ',', '.') }} đ
                        </h4>
                    </div>

                    <hr>

                    <div>
                        <strong>Ghi chú khách hàng:</strong>

                        <p class="text-muted mt-2 mb-0">
                            {{ $order->notes ?: 'Không có ghi chú.' }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        {{-- DANH SÁCH MÓN --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-basket me-2 text-primary"></i>
                        Các món trong đơn
                    </h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên món</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($order->orderItems as $index => $item)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            {{ $item->product_name ?? $item->product->name ?? 'Món ăn' }}
                                        </td>

                                        <td>
                                            {{ number_format($item->unit_price, 0, ',', '.') }} đ
                                        </td>

                                        <td>
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="text-danger fw-bold">
                                            {{ number_format($item->subtotal, 0, ',', '.') }} đ
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5"
                                            class="text-center text-muted py-4">
                                            Không có món ăn trong đơn hàng.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="text-end mt-3">
                        <span class="text-muted">Tổng tiền:</span>

                        <h3 class="text-danger fw-bold">
                            {{ number_format($order->total_amount, 0, ',', '.') }} đ
                        </h3>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- CẬP NHẬT TRẠNG THÁI --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-arrow-repeat me-2 text-primary"></i>
                Xử lý đơn hàng
            </h5>
        </div>

        <div class="card-body">

            @if($currentStatus === 'Pending')

                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>
                    Đơn hàng đang chờ Admin xác nhận.
                    Sau khi xác nhận, đơn sẽ được chuyển đến Chef.
                </div>

                <form action="{{ route('admin.orders.update-status', $order->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Trạng thái xử lý
                            </label>

                            <select name="status"
                                    class="form-select"
                                    required>

                                <option value="Confirmed">
                                    Đã xác nhận
                                </option>

                                <option value="Cancelled">
                                    Đã hủy
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Ghi chú cập nhật
                            </label>

                            <input type="text"
                                   name="note"
                                   class="form-control"
                                   maxlength="1000"
                                   placeholder="Nhập ghi chú nếu có">

                        </div>

                    </div>

                    <div class="mt-3">

                        <button type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Bạn có chắc chắn muốn cập nhật trạng thái đơn hàng?')">

                            <i class="bi bi-save me-1"></i>
                            Lưu trạng thái

                        </button>

                    </div>

                </form>

            @elseif($currentStatus === 'Confirmed')

                <div class="alert alert-info mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    Admin đã xác nhận đơn hàng.
                    Đơn đang chờ Chef tiếp nhận chế biến.
                </div>

            @elseif($currentStatus === 'Preparing')

                <div class="alert alert-warning mb-0">
                    <i class="bi bi-fire me-2"></i>
                    Chef đang chế biến đơn hàng.
                    Admin không thể thay đổi tiến độ chế biến.
                </div>

            @elseif($currentStatus === 'Ready')

                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    Chef đã hoàn thành món.
                    Đơn hàng đang chờ Staff phục vụ.
                </div>

            @elseif($currentStatus === 'Completed')

                <div class="alert alert-success mb-0">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Đơn hàng đã hoàn thành.
                </div>

            @elseif($currentStatus === 'Cancelled')

                <div class="alert alert-danger mb-0">
                    <i class="bi bi-x-circle me-2"></i>
                    Đơn hàng đã bị hủy.
                </div>

            @endif

        </div>
    </div>

    {{-- LỊCH SỬ ĐƠN HÀNG --}}
    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Lịch sử xử lý đơn hàng
            </h5>
        </div>

        <div class="card-body">

            @forelse($order->statusHistories->sortByDesc('created_at') as $history)

                <div class="border-start border-3 border-primary ps-3 pb-4 mb-2">

                    <div class="fw-semibold">

                        {{ $statusLabels[$history->old_status] ?? $history->old_status ?? 'Mới tạo' }}

                        <i class="bi bi-arrow-right mx-2"></i>

                        {{ $statusLabels[$history->new_status] ?? $history->new_status }}

                    </div>

                    <small class="text-muted">
                        {{ $history->created_at?->format('d/m/Y H:i:s') }}
                    </small>

                    @if($history->note)
                        <div class="small mt-1">
                            Ghi chú: {{ $history->note }}
                        </div>
                    @endif

                </div>

            @empty

                <p class="text-muted mb-0">
                    Chưa có lịch sử xử lý đơn hàng.
                </p>

            @endforelse

        </div>
    </div>

</div>

@endsection
