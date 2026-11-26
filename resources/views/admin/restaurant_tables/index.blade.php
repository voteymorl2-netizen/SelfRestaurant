
@extends('layouts.admin')

@section('title', 'Quản lý bàn ăn')

@section('content')
<div class="container-fluid py-3">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quản lý bàn ăn</h3>
            <p class="text-muted mb-0">Danh sách bàn ăn trong nhà hàng</p>
        </div>

        <a href="{{ route('admin.restaurant-tables.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Thêm bàn ăn
        </a>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tìm kiếm và lọc --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.restaurant-tables.index') }}"
                  class="row g-3">

                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Tìm theo mã bàn..."
                           value="{{ request('keyword') }}">
                </div>

                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">-- Tất cả trạng thái --</option>

                        <option value="Available"
                            @selected(request('status') == 'Available')>
                            Còn trống
                        </option>

                        <option value="Occupied"
                            @selected(request('status') == 'Occupied')>
                            Đang sử dụng
                        </option>

                        <option value="Reserved"
                            @selected(request('status') == 'Reserved')>
                            Đã đặt trước
                        </option>

                        <option value="Maintenance"
                            @selected(request('status') == 'Maintenance')>
                            Bảo trì
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>

                    <a href="{{ route('admin.restaurant-tables.index') }}"
                       class="btn btn-secondary">
                        Làm mới
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Danh sách bàn --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-grid-3x3-gap"></i>
                Danh sách bàn ăn
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">STT</th>
                            <th>Mã bàn</th>
                            <th class="text-center">Sức chứa</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">QR Code</th>
                            <th>Mô tả</th>
                            <th class="text-center" width="180">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tables as $table)
                            <tr>
                                {{-- STT --}}
                                <td class="text-center">
                                    {{ $loop->iteration + ($tables->currentPage() - 1) * $tables->perPage() }}
                                </td>

                                {{-- Mã bàn --}}
                                <td class="fw-semibold">
                                    {{ $table->table_number }}
                                </td>

                                {{-- Sức chứa --}}
                                <td class="text-center">
                                    <i class="bi bi-people"></i>
                                    {{ $table->capacity }} người
                                </td>

                                {{-- Trạng thái --}}
                                <td class="text-center">
                                    @if($table->status == 'Available')
                                        <span class="badge bg-success">Còn trống</span>
                                    @elseif($table->status == 'Occupied')
                                        <span class="badge bg-danger">Đang sử dụng</span>
                                    @elseif($table->status == 'Reserved')
                                        <span class="badge bg-warning text-dark">Đã đặt trước</span>
                                    @else
                                        <span class="badge bg-secondary">Bảo trì</span>
                                    @endif
                                </td>

                                {{-- QR Code --}}
                                <td class="text-center">
                                    @if($table->qrCode && $table->qrCode->qr_image_url)
                                        <img
                                            src="{{ asset('storage/' . $table->qrCode->qr_image_url) }}"
                                            alt="QR Code {{ $table->table_number }}"
                                            width="75"
                                            height="75"
                                            style="object-fit: contain;"
                                            class="border rounded p-1">

                                        <div class="mt-1">
                                            <a href="{{ asset('storage/' . $table->qrCode->qr_image_url) }}"
                                               target="_blank"
                                               class="small text-decoration-none">
                                                Xem QR
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-muted small">
                                            Chưa có QR
                                        </span>
                                    @endif
                                </td>

                                {{-- Mô tả --}}
                                <td>
                                    {{ $table->description ?: '—' }}
                                </td>

                                {{-- Thao tác --}}
                                <td class="text-center">

                                    <a href="{{ route('admin.restaurant-tables.show', $table->id) }}"
                                       class="btn btn-sm btn-info text-white"
                                       title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.restaurant-tables.edit', $table->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Chỉnh sửa">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.restaurant-tables.destroy', $table->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa bàn này?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Chưa có bàn ăn nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Phân trang --}}
            <div class="mt-3">
                {{ $tables->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
