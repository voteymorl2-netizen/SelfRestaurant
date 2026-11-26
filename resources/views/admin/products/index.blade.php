
@extends('layouts.admin')

@section('title', 'Quản lý món ăn')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quản lý món ăn</h3>
            <p class="text-muted mb-0">
                Quản lý thông tin món ăn và đồ uống của nhà hàng.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-danger">
            <i class="bi bi-plus-circle me-1"></i> Thêm món ăn
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tìm kiếm và lọc -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.products.index') }}" method="GET">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Tên món ăn</label>
                        <input type="text"
                               name="keyword"
                               class="form-control"
                               placeholder="Nhập tên món ăn..."
                               value="{{ request('keyword') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category_id" class="form-select">
                            <option value="">Tất cả danh mục</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="">Tất cả trạng thái</option>

                            <option value="1"
                                {{ request('status') === '1' ? 'selected' : '' }}>
                                Đang bán
                            </option>

                            <option value="0"
                                {{ request('status') === '0' ? 'selected' : '' }}>
                                Ngừng bán
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Tìm
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Danh sách món ăn</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Hình ảnh</th>
                            <th>Tên món ăn</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)
                            <tr>

                                <td>
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             width="65"
                                             height="55"
                                             class="rounded object-fit-cover">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width:65px;height:55px">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $product->name }}
                                </td>

                                <td>
                                    {{ $product->category->name ?? 'Không có danh mục' }}
                                </td>

                                <td class="text-danger fw-bold">
                                    {{ number_format($product->price, 0, ',', '.') }} đ
                                </td>

                                <td>
                                    @if($product->is_available)
                                        <span class="badge bg-success">Đang bán</span>
                                    @else
                                        <span class="badge bg-secondary">Ngừng bán</span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                       class="btn btn-info btn-sm text-white"
                                       title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa món ăn này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-basket fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Chưa có món ăn nào.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại Dashboard
        </a>
    </div>

</div>

@endsection
