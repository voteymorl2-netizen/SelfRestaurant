
@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')

<div class="container-fluid py-4">

    {{-- TIÊU ĐỀ --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Quản lý đơn hàng</h2>
            <p class="text-muted mb-0">
                Danh sách đơn hàng trong nhà hàng
            </p>
        </div>
    </div>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TÌM KIẾM VÀ LỌC --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.orders.index') }}" method="GET">

                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label">Mã đơn hàng</label>

                        <input
                            type="number"
                            name="keyword"
                            class="form-control"
                            placeholder="Nhập mã đơn hàng..."
                            value="{{ request('keyword') }}"
                            min="1">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Trạng thái</label>

                        <select name="status" class="form-select">

                            <option value="">
                                -- Tất cả trạng thái --
                            </option>

                            <option value="Pending"
                                {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                Chờ xác nhận
                            </option>

                            <option value="Confirmed"
                                {{ request('status') == 'Confirmed' ? 'selected' : '' }}>
                                Đã xác nhận
                            </option>

                            <option value="Preparing"
                                {{ request('status') == 'Preparing' ? 'selected' : '' }}>
                                Đang chế biến
                            </option>

                            <option value="Ready"
                                {{ request('status') == 'Ready' ? 'selected' : '' }}>
                                Sẵn sàng phục vụ
                            </option>

                            <option value="Completed"
                                {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                Hoàn thành
                            </option>

                            <option value="Cancelled"
                                {{ request('status') == 'Cancelled' ? 'selected' : '' }}>
                                Đã hủy
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                            Tìm kiếm
                        </button>

                        <a href="{{ route('admin.orders.index') }}"
                           class="btn btn-secondary">
                            Làm mới
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- DANH SÁCH ĐƠN HÀNG --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-receipt text-primary me-2"></i>
                Danh sách đơn hàng
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">STT</th>
                            <th>Mã đơn</th>
                            <th>Bàn ăn</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                {{-- STT --}}
                                <td class="text-center">
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>

                                {{-- MÃ ĐƠN --}}
                                <td>
                                    <strong>
                                        {{ $order->order_code ?? 'ORD-'.$order->id }}
                                    </strong>
                                </td>

                                {{-- BÀN ĂN --}}
                                <td>
                                    {{ $order->restaurantTable->table_number ?? 'Không xác định' }}
                                </td>

                                {{-- TỔNG TIỀN --}}
                                <td class="text-danger fw-bold">
                                    {{ number_format($order->total_amount ?? 0, 0, ',', '.') }} đ
                                </td>

                                {{-- TRẠNG THÁI --}}
                                <td>

                                    @switch($order->status)

                                        @case('Pending')
                                            <span class="badge bg-warning text-dark">
                                                Chờ xác nhận
                                            </span>
                                            @break

                                        @case('Confirmed')
                                            <span class="badge bg-primary">
                                                Đã xác nhận
                                            </span>
                                            @break

                                        @case('Preparing')
                                            <span class="badge bg-warning text-dark">
                                                Đang chế biến
                                            </span>
                                            @break

                                        @case('Ready')
                                            <span class="badge bg-info text-dark">
                                                Sẵn sàng phục vụ
                                            </span>
                                            @break

                                        @case('Completed')
                                            <span class="badge bg-success">
                                                Hoàn thành
                                            </span>
                                            @break

                                        @case('Cancelled')
                                            <span class="badge bg-danger">
                                                Đã hủy
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ $order->status }}
                                            </span>

                                    @endswitch

                                </td>

                                {{-- NGÀY TẠO --}}
                                <td>
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </td>

                                {{-- THAO TÁC --}}
                                <td class="text-center">

                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="btn btn-sm btn-info text-white">

                                        <i class="bi bi-eye"></i>
                                        Chi tiết

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                    Chưa có đơn hàng nào.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PHÂN TRANG --}}
            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
