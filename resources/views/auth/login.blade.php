
@extends('layouts.app')

@section('title', 'Đăng nhập - SelfRestaurant')

@section('content')

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card shadow border-0 rounded-4" style="max-width: 430px; width: 100%;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <i class="bi bi-shop text-danger" style="font-size: 55px;"></i>

                <h3 class="fw-bold mt-2">SelfRestaurant</h3>

                <p class="text-muted">
                    Đăng nhập hệ thống quản lý nhà hàng
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control form-control-lg"
                           value="{{ old('email') }}"
                           placeholder="Nhập email"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mật khẩu</label>

                    <input type="password"
                           name="password"
                           class="form-control form-control-lg"
                           placeholder="Nhập mật khẩu"
                           required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Đăng nhập
                    </button>
                </div>

            </form>

            <div class="text-center mt-4">
                <small class="text-muted">
                    © {{ date('Y') }} SelfRestaurant
                </small>
            </div>

        </div>
    </div>
</div>

@endsection
