
@extends('layouts.admin')

@section('title', 'Dashboard Admin - SelfRestaurant')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">
            Chào mừng bạn đến với hệ thống quản lý nhà hàng SelfRestaurant.
        </p>
    </div>

    <span class="badge bg-primary fs-6">
        <i class="bi bi-person-check me-1"></i>
        Administrator
    </span>
</div>

{{-- THỐNG KÊ --}}
<div class="row g-4">

    {{-- DANH MỤC --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Danh mục</p>
                        <h3 class="fw-bold">
                            {{ \App\Models\Category::count() }}
                        </h3>
                    </div>
                    <i class="bi bi-tags fs-1 text-primary"></i>
                </div>

                <a href="{{ route('admin.categories.index') }}"
                   class="btn btn-outline-primary btn-sm mt-3">
                    Quản lý danh mục
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- SẢN PHẨM --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Món ăn</p>
                        <h3 class="fw-bold">
                            {{ \App\Models\Product::count() }}
                        </h3>
                    </div>
                    <i class="bi bi-cup-hot fs-1 text-success"></i>
                </div>

                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-outline-success btn-sm mt-3">
                    Quản lý món ăn
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- BÀN ĂN --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Bàn ăn</p>
                        <h3 class="fw-bold">
                            {{ \App\Models\RestaurantTable::count() }}
                        </h3>
                    </div>
                    <i class="bi bi-grid fs-1 text-warning"></i>
                </div>

                <a href="{{ route('admin.restaurant-tables.index') }}"
                   class="btn btn-outline-warning btn-sm mt-3">
                    Quản lý bàn ăn
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ĐƠN HÀNG --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Đơn hàng</p>
                        <h3 class="fw-bold">
                            {{ \App\Models\Order::count() }}
                        </h3>
                    </div>

                    <i class="bi bi-receipt fs-1 text-danger"></i>
                </div>

                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-outline-danger btn-sm mt-3">
                    Quản lý đơn hàng
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>

    {{-- NHÂN VIÊN --}}
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Nhân viên</p>
                        <h3 class="fw-bold">
                            {{ \App\Models\User::whereHas('role', function ($query) {
                                $query->whereIn('name', ['Staff', 'Chef']);
                            })->count() }}
                        </h3>
                    </div>

                    <i class="bi bi-people fs-1 text-info"></i>
                </div>

                <a href="{{ route('admin.employees.index') }}"
                   class="btn btn-outline-info btn-sm mt-3">
                    Quản lý nhân viên
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>


{{-- THÔNG TIN HỆ THỐNG --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-info-circle text-primary me-2"></i>
            Thông tin hệ thống
        </h5>

        <p class="text-muted mb-0">
            SelfRestaurant là hệ thống quản lý nhà hàng tự phục vụ,
            hỗ trợ quản lý danh mục, món ăn, bàn ăn và đơn hàng.
        </p>

    </div>
</div>

@endsection
