
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Chef - SelfRestaurant')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <aside class="col-lg-2 col-md-3 bg-dark text-white min-vh-100 p-3">

            <div class="fs-4 fw-bold text-center py-3 mb-4">
                <i class="bi bi-fire text-danger"></i>
                Chef Panel
            </div>

            <div class="nav flex-column gap-2">

                <a href="{{ route('chef.dashboard') }}"
                   class="nav-link text-white rounded {{ request()->routeIs('chef.dashboard') ? 'bg-danger' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('chef.orders.index') }}"
   class="nav-link text-white rounded {{ request()->routeIs('chef.orders.*') ? 'bg-danger' : '' }}">
    <i class="bi bi-receipt me-2"></i>
    Quản lý đơn hàng
</a>

            </div>

            <hr class="border-secondary my-4">

            <p class="text-secondary small px-2">TÀI KHOẢN</p>

            <div class="px-2 mb-3">
                <i class="bi bi-person-circle me-2"></i>
                {{ auth()->user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Đăng xuất
                </button>
            </form>

        </aside>

        <!-- Main content -->
        <main class="col-lg-10 col-md-9 p-4">

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Khu vực đầu bếp</h5>

                    <span class="text-secondary">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </div>

            @yield('content')

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
