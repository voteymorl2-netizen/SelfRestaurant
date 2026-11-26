<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - SelfRestaurant')</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .admin-navbar {
            height: 58px;
            background: #2789ed;
            color: white;
            position: fixed;
            top: 0;
            right: 0;
            left: 260px;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .admin-brand {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 58px;
            background: #0875df;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
            z-index: 1040;
        }

        .admin-sidebar {
            position: fixed;
            top: 58px;
            left: 0;
            bottom: 0;
            width: 260px;
            background: #29323b;
            overflow-y: auto;
            z-index: 1020;
        }

        .admin-sidebar .nav-link {
            color: #e5e7eb;
            padding: 13px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: .2s;
        }

        .admin-sidebar .nav-link:hover {
            background: #3b4652;
            color: white;
        }

        .admin-sidebar .nav-link.active {
            background: #4b5968;
            color: white;
            border-left: 4px solid #2789ed;
        }

        .admin-main {
            margin-left: 260px;
            padding: 85px 25px 30px;
            min-height: 100vh;
        }

        .sidebar-heading {
            color: #9ca3af;
            font-size: 11px;
            text-transform: uppercase;
            padding: 18px 16px 8px;
        }

        .admin-content {
            width: 100%;
        }

        @media (max-width: 768px) {
            .admin-brand {
                width: 65px;
                font-size: 0;
            }

            .admin-brand i {
                font-size: 24px;
            }

            .admin-navbar {
                left: 65px;
            }

            .admin-sidebar {
                width: 65px;
            }

            .admin-sidebar .nav-link {
                justify-content: center;
                padding: 15px 5px;
            }

            .admin-sidebar .nav-link span,
            .sidebar-heading {
                display: none;
            }

            .admin-main {
                margin-left: 65px;
                padding: 80px 12px 25px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- LOGO -->
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <i class="bi bi-shop me-2"></i>
        SelfRestaurant
    </a>

    <!-- TOP NAVBAR -->
    <nav class="admin-navbar">

        <div>
            <i class="bi bi-list fs-4"></i>
            <span class="ms-2">Admin Panel</span>
        </div>

        <div class="d-flex align-items-center gap-3">

            <span>
                <i class="bi bi-person-circle me-1"></i>
                {{ Auth::user()?->name ?? 'Administrator' }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Đăng xuất
                </button>
            </form>

        </div>

    </nav>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-heading">Menu chính</div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 fs-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <div class="sidebar-heading">Quản lý nhà hàng</div>

            <li class="nav-item">
                <a href="{{ route('admin.categories.index') }}"
                    class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags fs-5"></i>
                    <span>Danh mục</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.products.index') }}"
                    class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-cup-hot fs-5"></i>
                    <span>Sản phẩm</span>
                </a>
            </li>


            <li class="nav-item">
                <a href="{{ route('admin.restaurant-tables.index') }}"
                    class="nav-link {{ request()->routeIs('admin.restaurant-tables.*') ? 'active' : '' }}">
                    <i class="bi bi-grid fs-5"></i>
                    <span>Bàn ăn</span>
                </a>
            </li>



            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}" class="nav-link">
                    <i class="bi bi-receipt fs-5"></i>
                    <span>Đơn hàng</span>
                </a>
            </li>


            <div class="sidebar-heading">Hệ thống</div>

            
<li class="nav-item">
    <a href="{{ route('admin.employees.index') }}"
        class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
        <i class="bi bi-people fs-5"></i>
        <span>Nhân viên</span>
    </a>
</li>


        </ul>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>