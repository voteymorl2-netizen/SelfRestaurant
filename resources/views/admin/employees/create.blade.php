
@extends('layouts.admin')

@section('title', 'Thêm nhân viên')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-secondary mb-1">Thêm nhân viên</h3>
            <p class="text-muted mb-0">Tạo tài khoản nhân viên mới</p>
        </div>

        <a href="{{ route('admin.employees.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="text-success mb-0">Thông tin nhân viên</h5>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('admin.employees.store') }}"
                  method="POST">

                @csrf

                <div class="row g-3">

                    {{-- Họ và tên --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Họ và tên <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nhập họ và tên">

                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Email <span class="text-danger">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="example@gmail.com">

                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Số điện thoại --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Số điện thoại
                        </label>

                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Nhập số điện thoại">

                        @error('phone')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Địa chỉ --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Địa chỉ</label>

                        <input type="text"
                               name="address"
                               value="{{ old('address') }}"
                               class="form-control @error('address') is-invalid @enderror"
                               placeholder="Nhập địa chỉ">

                        @error('address')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Vai trò --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Vai trò <span class="text-danger">*</span>
                        </label>

                        <select name="role_id"
                                class="form-select @error('role_id') is-invalid @enderror">

                            <option value="">-- Chọn vai trò --</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name == 'Staff' ? 'Nhân viên' : 'Đầu bếp' }}
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mật khẩu --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Mật khẩu <span class="text-danger">*</span>
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Ít nhất 8 ký tự">

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Xác nhận mật khẩu --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Xác nhận mật khẩu <span class="text-danger">*</span>
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Nhập lại mật khẩu">
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.employees.index') }}"
                       class="btn btn-light border">
                        Hủy
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus me-1"></i>
                        Lưu nhân viên
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
