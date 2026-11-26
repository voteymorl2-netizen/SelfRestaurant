
@extends('layouts.admin')

@section('title', 'Thêm bàn ăn')

@section('content')
<div class="container-fluid py-3">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Thêm bàn ăn</h3>
            <p class="text-muted mb-0">
                Nhập thông tin để thêm bàn ăn mới vào nhà hàng
            </p>
        </div>

        <a href="{{ route('admin.restaurant-tables.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    {{-- Thông báo lỗi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Vui lòng kiểm tra lại thông tin:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form thêm bàn ăn --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-grid-3x3-gap"></i>
                Thông tin bàn ăn
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.restaurant-tables.store') }}"
                  method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Mã bàn --}}
                    <div class="col-md-6">
                        <label for="table_number" class="form-label fw-semibold">
                            Mã bàn <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="table_number"
                               id="table_number"
                               class="form-control @error('table_number') is-invalid @enderror"
                               value="{{ old('table_number') }}"
                               placeholder="Ví dụ: B01"
                               maxlength="20"
                               required>

                        @error('table_number')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Sức chứa --}}
                    <div class="col-md-6">
                        <label for="capacity" class="form-label fw-semibold">
                            Sức chứa (người) <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="capacity"
                               id="capacity"
                               class="form-control @error('capacity') is-invalid @enderror"
                               value="{{ old('capacity', 2) }}"
                               min="1"
                               max="100"
                               required>

                        @error('capacity')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Trạng thái --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">
                            Trạng thái <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="">-- Chọn trạng thái --</option>

                            <option value="Available"
                                @selected(old('status', 'Available') == 'Available')>
                                Còn trống
                            </option>

                            <option value="Occupied"
                                @selected(old('status') == 'Occupied')>
                                Đang sử dụng
                            </option>

                            <option value="Reserved"
                                @selected(old('status') == 'Reserved')>
                                Đã đặt trước
                            </option>

                            <option value="Maintenance"
                                @selected(old('status') == 'Maintenance')>
                                Bảo trì
                            </option>
                        </select>

                        @error('status')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Mô tả --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">
                            Mô tả
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Nhập mô tả về bàn ăn (nếu có)...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                {{-- Nút thao tác --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.restaurant-tables.index') }}"
                       class="btn btn-secondary">
                        Hủy
                    </a>

                    <button type="reset" class="btn btn-outline-warning">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Nhập lại
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Lưu bàn ăn
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
