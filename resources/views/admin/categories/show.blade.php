
@extends('layouts.admin')

@section('title', 'Chi tiết danh mục')

@section('content')
<div class="container-fluid">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Chi tiết danh mục</h3>
            <p class="text-muted mb-0">Thông tin chi tiết của danh mục sản phẩm</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>

            <a href="{{ route('admin.categories.edit', $category->id) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Chỉnh sửa
            </a>
        </div>
    </div>

    {{-- Thông tin danh mục --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Thông tin danh mục</h5>
        </div>

        <div class="card-body">
            <div class="row">

                {{-- Hình ảnh --}}
                <div class="col-md-4 text-center mb-4">
                    <label class="fw-bold d-block mb-3">Hình ảnh danh mục</label>

                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}"
                             alt="{{ $category->name }}"
                             class="img-thumbnail"
                             style="width: 250px; height: 200px; object-fit: cover;">
                    @else
                        <div class="border rounded d-flex align-items-center justify-content-center bg-light mx-auto"
                             style="width: 250px; height: 200px;">
                            <div class="text-muted">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mb-0">Chưa có hình ảnh</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Nội dung --}}
                <div class="col-md-8">

                    <div class="mb-4">
                        <label class="text-muted small">ID danh mục</label>
                        <h6 class="fw-bold">{{ $category->id }}</h6>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Tên danh mục</label>
                        <h5 class="fw-bold">{{ $category->name }}</h5>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Trạng thái</label>
                        <div>
                            @if($category->is_active)
                                <span class="badge bg-success">Đang hoạt động</span>
                            @else
                                <span class="badge bg-danger">Ngừng hoạt động</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Ngày tạo</label>
                        <p class="mb-0">
                            {{ $category->created_at?->format('d/m/Y H:i') ?? '—' }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Cập nhật lần cuối</label>
                        <p class="mb-0">
                            {{ $category->updated_at?->format('d/m/Y H:i') ?? '—' }}
                        </p>
                    </div>

                </div>
            </div>

            <hr>

            {{-- Mô tả --}}
            <div>
                <label class="fw-bold mb-2">Mô tả</label>
                <div class="p-3 bg-light rounded">
                    {{ $category->description ?: 'Chưa có mô tả cho danh mục này.' }}
                </div>
            </div>

            {{-- Sản phẩm thuộc danh mục --}}
            <div class="mt-4">
                <h5 class="fw-bold mb-3">
                    Sản phẩm thuộc danh mục
                    <span class="badge bg-primary">
                        {{ $category->products->count() }}
                    </span>
                </h5>

                @if($category->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($category->products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>
                                            {{ number_format($product->price, 0, ',', '.') }} VNĐ
                                        </td>
                                        <td>
                                            @if($product->is_available)
                                                <span class="badge bg-success">Đang bán</span>
                                            @else
                                                <span class="badge bg-danger">Ngừng bán</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        Danh mục này chưa có sản phẩm nào.
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
