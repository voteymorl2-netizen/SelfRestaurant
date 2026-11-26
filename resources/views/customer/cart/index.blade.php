<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SelfRestaurant - Giỏ hàng</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar bg-white border-bottom sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold fs-4 text-danger" href="{{ route('customer.menu', $qrCode->qr_token) }}">
                <i class="bi bi-shop me-2"></i>
                SelfRestaurant
            </a>

            <span class="text-secondary">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                Bàn {{ $qrCode->restaurantTable->table_number ?? 'Chưa xác định' }}
            </span>

        </div>
    </nav>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    <main class="container py-4">

        <div class="mb-4">
            <h3 class="fw-bold">
                <i class="bi bi-cart3 text-danger me-2"></i>
                Giỏ hàng của bạn
            </h3>

            <p class="text-secondary">
                Kiểm tra món ăn trước khi xác nhận đặt món.
            </p>
        </div>

        @if(!$cart || $cart->cartItems->isEmpty())

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5">

                    <i class="bi bi-cart-x display-1 text-secondary"></i>

                    <h5 class="fw-bold mt-3">
                        Giỏ hàng đang trống
                    </h5>

                    <p class="text-secondary">
                        Hãy chọn món ăn yêu thích của bạn.
                    </p>

                    <a href="{{ route('customer.menu', $qrCode->qr_token) }}" class="btn btn-danger rounded-pill px-4">
                        <i class="bi bi-arrow-left me-2"></i>
                        Quay lại thực đơn
                    </a>

                </div>
            </div>

       @else

    @php
        $hasUnavailableItems = $cart->cartItems->contains(function ($item) {
            return !$item->product || !$item->product->is_available;
        });
    @endphp

    <div class="row g-4">

                <div class="col-lg-8">

                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-header bg-white border-0 p-4">
                            <h5 class="fw-bold mb-0">
                                Món đã chọn
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            @foreach($cart->cartItems as $item)

                                                <div
                                                    class="row align-items-center g-3
                                                                                                                {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">

                                                    <div class="col-3 col-md-2">

                                                        @if($item->product && $item->product->image)

                                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid rounded-3"
                                                                alt="{{ $item->product->name }}">

                                                        @else

                                                            <div class="bg-light rounded-3 text-center p-3">
                                                                <i class="bi bi-image text-secondary fs-3"></i>
                                                            </div>

                                                        @endif

                                                    </div>

                                                    <div class="col-9 col-md-6">

                                                        <h6 class="fw-bold mb-1">
    {{ $item->product->name ?? 'Món ăn không tồn tại' }}
</h6>

@if(!$item->product || !$item->product->is_available)
    <span class="badge bg-danger mb-2">
        <i class="bi bi-exclamation-circle me-1"></i>
        HẾT MÓN
    </span>

    <div class="text-danger small">
        Món này hiện không thể đặt hàng.
    </div>
@endif

                                                        <div class="text-secondary small">
                                                            Đơn giá:
                                                            {{ number_format($item->unit_price, 0, ',', '.') }} đ
                                                        </div>


                                                        <div class="d-flex align-items-center gap-2 mt-2">

                                                            {{-- Nút giảm --}}
                                                            <form action="{{ route('customer.cart.decrease', [
                                    'token' => $qrCode->qr_token,
                                    'itemId' => $item->id
                                ]) }}" method="POST">
                                                                @csrf

                                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                                    aria-label="Giảm số lượng">
                                                                    <i class="bi bi-dash"></i>
                                                                </button>
                                                            </form>

                                                            {{-- Số lượng --}}
                                                            <span class="fw-bold">{{ $item->quantity }}</span>

                                                            {{-- Nút tăng --}}
                                                            <form action="{{ route('customer.cart.increase', [
                                    'token' => $qrCode->qr_token,
                                    'itemId' => $item->id
                                ]) }}" method="POST">
                                                                @csrf

                                                                <button
    type="submit"
    class="btn btn-outline-success btn-sm"
    aria-label="Tăng số lượng"
    {{ !$item->product || !$item->product->is_available ? 'disabled' : '' }}
>
    <i class="bi bi-plus"></i>
</button>
                                                            </form>

                                                        </div>


                                                    </div>

                                                    <div class="col-12 col-md-4 text-md-end">

                                                        <div class="fw-bold text-danger">
                                                            {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }} đ
                                                        </div>

                                                    </div>

                                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-body p-4">

                            <h5 class="fw-bold mb-4">
                                Tổng đơn hàng
                            </h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-secondary">
                                    Số lượng món
                                </span>

                                <span class="fw-semibold">
                                    {{ $cart->cartItems->sum('quantity') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between border-top pt-3">

                                <span class="fw-bold">
                                    Tổng tiền
                                </span>

                                <h5 class="fw-bold text-danger">
                                    {{ number_format($total, 0, ',', '.') }} đ
                                </h5>

                            </div>

                            <div class="d-grid gap-2 mt-4">

                                <form action="{{ route('customer.cart.checkout', $qrCode->qr_token) }}"
      method="POST">
    @csrf

    <div class="mb-3">
        <label for="notes" class="form-label">
            Ghi chú cho nhà hàng
        </label>

        <textarea name="notes"
                  id="notes"
                  class="form-control"
                  rows="2"
                  placeholder="Ví dụ: Không cay, ít đá...">{{ old('notes') }}</textarea>

        @error('notes')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    @if($hasUnavailableItems)

    <div class="alert alert-danger small">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Giỏ hàng có món đã hết. Vui lòng xóa món hết hàng trước khi đặt.
    </div>

    <button type="button" class="btn btn-secondary w-100" disabled>
        <i class="bi bi-lock me-1"></i>
        Chưa thể xác nhận đặt hàng
    </button>

@else

    <button type="submit" class="btn btn-danger w-100">
        <i class="bi bi-check-circle"></i>
        Xác nhận đặt hàng
    </button>

@endif
</form>

                                <a href="{{ route('customer.menu', $qrCode->qr_token) }}"
                                    class="btn btn-outline-secondary rounded-pill">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Tiếp tục chọn món
                                </a>

                            </div>

                            <p class="text-secondary small mt-3 mb-0">
                                Chức năng xác nhận đặt món sẽ được hoàn thiện ở bước tiếp theo.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        @endif

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>