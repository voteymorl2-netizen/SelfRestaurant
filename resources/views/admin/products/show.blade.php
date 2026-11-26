
@extends('layouts.admin')

@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Chi tiết sản phẩm</h3>
            <p class="text-muted mb-0">Thông tin chi tiết của sản phẩm</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>

            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Sửa
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row">

                <div class="col-md-4 text-center mb-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="img-fluid rounded-3 shadow-sm"
                             style="max-height:300px;object-fit:cover;">
                    @else
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                             style="height:250px;">
                            <i class="bi bi-image text-secondary" style="font-size:70px;"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="fw-bold">{{ $product->name }}</h3>

                    <p class="text-muted mb-3">
                        Mã sản phẩm: #{{ $product->id }}
                    </p>

                    <h4 class="text-danger fw-bold mb-4">
                        {{ number_format($product->price, 0, ',', '.') }} VNĐ
                    </h4>

                    <div class="mb-3">
                        <strong>Danh mục:</strong>
                        {{ $product->category->name ?? 'Chưa có danh mục' }}
                    </div>

                    <div class="mb-3">
                        <strong>Trạng thái:</strong>

                        @if($product->is_available)
                            <span class="badge bg-success">Đang kinh doanh</span>
                        @else
                            <span class="badge bg-danger">Ngừng kinh doanh</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>Mô tả:</strong>
                        <p class="text-muted mt-2">
                            {{ $product->description ?: 'Chưa có mô tả.' }}
                        </p>
                    </div>

                    <div class="text-muted small">
                        Ngày tạo: {{ $product->created_at?->format('d/m/Y H:i') }}
                        <br>
                        Cập nhật: {{ $product->updated_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
