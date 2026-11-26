
@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-secondary fw-normal mb-1">
                Quản lý danh mục
            </h3>
            <p class="text-muted mb-0">
                Quản lý danh mục món ăn trong nhà hàng
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i>
            Thêm danh mục
        </a>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="text-success mb-0">
                <i class="bi bi-tags me-2"></i>
                Danh sách danh mục
            </h5>
        </div>

        <div class="card-body">

            {{-- Thông báo --}}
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

            {{-- Tìm kiếm --}}
            <form action="{{ route('admin.categories.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           value="{{ request('keyword') }}"
                           class="form-control"
                           placeholder="Nhập tên danh mục...">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Tìm kiếm
                    </button>
                </div>

                <div class="col-auto">
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-outline-secondary">
                        Làm mới
                    </a>
                </div>
            </form>

            {{-- Bảng danh mục --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="65">Mã</th>
                            <th width="110">Hình ảnh</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th width="150" class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $category->id }}
                                </td>

                                <td>
                                    @if($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}"
                                             alt="{{ $category->name }}"
                                             width="75"
                                             height="55"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <div class="bg-light rounded text-center"
                                             style="width:75px;height:55px;line-height:55px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    {{ $category->description ?: 'Chưa có mô tả' }}
                                </td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">
                                            Đang hoạt động
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Ngừng hoạt động
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $category->created_at?->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin.categories.show', $category->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Chỉnh sửa">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Xóa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-5 text-muted">
                                    <i class="bi bi-tags fs-1 d-block mb-2"></i>
                                    Chưa có danh mục nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Phân trang --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $categories->withQueryString()->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
