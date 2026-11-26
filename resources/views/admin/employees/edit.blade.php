
@extends('layouts.admin')

@section('title', 'Sửa nhân viên')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-secondary mb-1">Sửa nhân viên</h3>
            <p class="text-muted mb-0">Cập nhật thông tin nhân viên</p>
        </div>

        <a href="{{ route('admin.employees.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="text-success mb-0">Thông tin nhân viên</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.employees.update', $employee->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Họ và tên *</label>
                        <input type="text" name="name"
                               value="{{ old('name', $employee->name) }}"
                               class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email *</label>
                        <input type="email" name="email"
                               value="{{ old('email', $employee->email) }}"
                               class="form-control @error('email') is-invalid @enderror">

                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Số điện thoại</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $employee->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">

                        @error('phone')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <input type="text" name="address"
                               value="{{ old('address', $employee->address) }}"
                               class="form-control @error('address') is-invalid @enderror">

                        @error('address')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vai trò *</label>

                        <select name="role_id"
                                class="form-select @error('role_id') is-invalid @enderror">

                            <option value="">-- Chọn vai trò --</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id', $employee->role_id) == $role->id ? 'selected' : '' }}>
                                    {{ $role->name == 'Staff' ? 'Nhân viên' : 'Đầu bếp' }}
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6 class="fw-bold">Đổi mật khẩu (không bắt buộc)</h6>
                        <p class="text-muted small">
                            Để trống nếu muốn giữ mật khẩu hiện tại.
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mật khẩu mới</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Nhập mật khẩu mới">

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Nhập lại mật khẩu mới">
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.employees.index') }}"
                       class="btn btn-light border">Hủy</a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Cập nhật
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
