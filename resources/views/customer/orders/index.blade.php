
@extends('layouts.app')

@section('title', 'Đơn hàng của tôi - SelfRestaurant')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Đơn hàng của tôi</h2>
            <p class="text-muted mb-0">
                Bàn: {{ $qrCode->restaurantTable->table_number ?? 'Không xác định' }}
            </p>
        </div>

        <a href="{{ route('customer.menu', $qrCode->qr_token) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
            Xem thực đơn
        </a>
    </div>

    @forelse($orders as $order)
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <strong>
                        {{ $order->order_code ?? '#' . $order->id }}
                    </strong>

                    <div class="small text-muted">
                        {{ $order->created_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

                @php
                    $statusInfo = [
                        'Pending' => ['Chờ xác nhận', 'warning'],
                        'Confirmed' => ['Đã xác nhận', 'primary'],
                        'Preparing' => ['Đang chế biến', 'info'],
                        'Ready' => ['Món đã sẵn sàng', 'success'],
                        'Completed' => ['Đã hoàn thành', 'success'],
                        'Cancelled' => ['Đã hủy', 'danger'],
                    ];

                    $currentStatus = $statusInfo[$order->status]
                        ?? [$order->status, 'secondary'];
                @endphp

                <span class="badge bg-{{ $currentStatus[1] }}">
                    {{ $currentStatus[0] }}
                </span>
            </div>

            <div class="card-body">

                {{-- Danh sách món --}}
                @foreach($order->orderItems as $item)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <div>
                            <strong>{{ $item->product_name }}</strong>
                            <div class="text-muted small">
                                {{ number_format($item->unit_price, 0, ',', '.') }} đ
                                × {{ $item->quantity }}
                            </div>
                        </div>

                        <div class="fw-bold">
                            {{ number_format($item->subtotal, 0, ',', '.') }} đ
                        </div>
                    </div>
                @endforeach

                <div class="text-end mt-3">
                    <h5 class="fw-bold text-danger">
                        Tổng tiền:
                        {{ number_format($order->total_amount, 0, ',', '.') }} đ
                    </h5>
                </div>

                {{-- Lịch sử trạng thái --}}
                <div class="mt-3">
                    <h6 class="fw-bold">Tiến trình đơn hàng</h6>

                    @forelse($order->statusHistories->sortBy('created_at') as $history)
                        <div class="small mb-2">
                            <i class="bi bi-clock-history text-primary"></i>

                            <strong>{{ $history->new_status }}</strong>

                            <span class="text-muted">
                                — {{ $history->created_at?->format('d/m/Y H:i') }}
                            </span>

                            @if($history->note)
                                <div class="text-muted ms-4">
                                    {{ $history->note }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small">
                            Chưa có lịch sử cập nhật.
                        </p>
                    @endforelse
                </div>

                @if($order->notes)
                    <div class="alert alert-light mt-3 mb-0">
                        <strong>Ghi chú:</strong> {{ $order->notes }}
                    </div>
                @endif

            </div>
        </div>

    @empty
        <div class="alert alert-info text-center">
            Bạn chưa có đơn hàng nào.
        </div>
    @endforelse

    <div class="mt-3">
        {{ $orders->links() }}
    </div>

</div>
@endsection
