
@extends('layouts.admin')

@section('title', 'Quản lý nhân viên')

@section('content')

<div class="container-fluid py-4">

    <h3 class="text-secondary fw-normal mb-4">
        Quản lý nhân viên
    </h3>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="text-success mb-0">Danh sách nhân viên</h5>
        </div>

        <div class="card-body">

            {{-- THÔNG BÁO --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- TÌM KIẾM VÀ THÊM NHÂN VIÊN --}}
            <div class="row align-items-center mb-4">

                <div class="col-md-6">
                    <form action="{{ route('admin.employees.index') }}"
                          method="GET"
                          class="d-flex gap-2">

                        <input type="text"
                               name="keyword"
                               value="{{ request('keyword') }}"
                               class="form-control"
                               placeholder="Tìm tên, email hoặc số điện thoại...">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Tìm
                        </button>
                    </form>
                </div>

                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('admin.employees.create') }}"
                       class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Thêm nhân viên
                    </a>
                </div>

            </div>

            {{-- BẢNG NHÂN VIÊN --}}
            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Mã</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($employees as $employee)

                            <tr>
                                <td>{{ $employee->id }}</td>

                                <td class="fw-semibold">
                                    {{ $employee->name }}
                                </td>

                                <td>{{ $employee->email }}</td>

                                <td>
                                    {{ $employee->phone ?: 'Chưa cập nhật' }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $employee->role->name ?? 'Chưa phân quyền' }}
                                    </span>
                                </td>

                                {{-- TRẠNG THÁI --}}
                                <td>
                                    @if($employee->is_active)
                                        <span class="badge bg-success">
                                            Đang hoạt động
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Đã khóa
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $employee->created_at?->format('d/m/Y') }}
                                </td>

                                {{-- CÁC NÚT THAO TÁC --}}
                                <td>
                                    <div class="d-flex gap-1">

                                        {{-- NÚT SỬA --}}
                                        <a href="{{ route('admin.employees.edit', $employee->id) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                            Sửa
                                        </a>

                                        {{-- NÚT KHÓA / MỞ KHÓA --}}
                                        <form action="{{ route('admin.employees.toggle-status', $employee->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('{{ $employee->is_active ? 'Bạn có chắc muốn khóa tài khoản này?' : 'Bạn có chắc muốn mở khóa tài khoản này?' }}')">

                                            @csrf
                                            @method('PATCH')

                                            @if($employee->is_active)
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="bi bi-lock-fill"></i>
                                                    Khóa
                                                </button>
                                            @else
                                                <button type="submit"
                                                        class="btn btn-success btn-sm">
                                                    <i class="bi bi-unlock-fill"></i>
                                                    Mở khóa
                                                </button>
                                            @endif

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                                    Chưa có nhân viên nào.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PHÂN TRANG --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $employees->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
