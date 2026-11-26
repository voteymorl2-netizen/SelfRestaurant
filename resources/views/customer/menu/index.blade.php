<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SelfRestaurant - Đặt món</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    


</head>

<body class="bg-light">

    {{-- ======================================================
    NAVBAR
    ====================================================== --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container-fluid px-lg-5">

            <a class="navbar-brand fw-bold fs-4 text-danger" href="#">
                <i class="bi bi-shop me-2"></i>
                SelfRestaurant
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="customerNavbar">

                <ul class="navbar-nav me-auto ms-lg-4">

                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="#menu-section">
                            Thực đơn
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link text-secondary">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            Bàn {{ $qrCode->restaurantTable->table_number ?? 'Chưa xác định' }}
                        </span>
                    </li>

                </ul>

                    <div class="d-flex align-items-center gap-2">

                       <form class="d-flex" onsubmit="return false;">
    <input
        id="menuSearch"
        class="form-control rounded-pill"
        type="search"
        placeholder="Tìm món ăn..."
        aria-label="Tìm món ăn"
        autocomplete="off">
</form>

                        {{-- NÚT TÀI KHOẢN --}}
                        <button class="btn btn-light rounded-circle" type="button">
                            <i class="bi bi-person"></i>
                        </button>

                        {{-- NÚT GIỎ HÀNG --}}
<a href="{{ route('customer.cart.index', $qrCode->qr_token) }}"
   class="btn btn-danger rounded-circle position-relative">

    <i class="bi bi-cart3"></i>

    @if($cartCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle
                     badge rounded-pill bg-warning text-dark">
            {{ $cartCount }}
        </span>
    @endif
</a>

{{-- NÚT ĐƠN HÀNG --}}
<a href="{{ route('customer.orders.index', $qrCode->qr_token) }}"
   class="btn btn-outline-primary">
    <i class="bi bi-receipt"></i>
    Đơn hàng
</a>
            

                        </a>

                    </div>

                </div>

            </div>
        </div>
    </nav>


    {{-- ======================================================
    MAIN CONTENT
    ====================================================== --}}
    <main class="container-fluid px-lg-5 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng">
                </button>
            </div>
        @endif

        {{-- ==================================================
        PROMOTION BANNERS
        ================================================== --}}
        <div class="row g-3 mb-5">

            {{-- BANNER 1 --}}
            <div class="col-12 col-md-4">

                <div class="card border-0 rounded-4 shadow-sm h-100 d-flex flex-column overflow-hidden">

                    <div class="ratio ratio-16x9">

                        <img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=80"
                            class="w-100 h-100 object-fit-cover" alt="Món ăn ngon">

                    </div>

                    <div class="card-img-overlay bg-danger bg-opacity-50
                            d-flex flex-column justify-content-center text-white">

                        <h4 class="fw-bold">
                            Món ngon yêu thích
                        </h4>

                        <p>
                            Chọn món bạn thích, thưởng thức ngay tại bàn.
                        </p>

                        <a href="#menu-section" class="btn btn-light text-danger fw-bold align-self-start">
                            ĐẶT MÓN NGAY
                        </a>

                    </div>

                </div>

            </div>


            {{-- BANNER 2 --}}
            <div class="col-12 col-md-4">

                <div class="card border-0 rounded-4 overflow-hidden shadow-sm">

                    <div class="ratio ratio-16x9">

                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=80"
                            class="w-100 h-100 object-fit-cover" alt="Hamburger">

                    </div>

                    <div class="card-img-overlay bg-success bg-opacity-50
                            d-flex flex-column justify-content-center text-white">

                        <h4 class="fw-bold">
                            Đói bụng rồi?
                        </h4>

                        <p>
                            Những món ăn hấp dẫn đang chờ bạn.
                        </p>

                        <a href="#menu-section" class="btn btn-dark fw-bold align-self-start">
                            KHÁM PHÁ
                        </a>

                    </div>

                </div>

            </div>


            {{-- BANNER 3 --}}
            <div class="col-12 col-md-4">

                <div class="card border-0 rounded-4 overflow-hidden shadow-sm">

                    <div class="ratio ratio-16x9">

                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=80"
                            class="w-100 h-100 object-fit-cover" alt="Không gian nhà hàng">

                    </div>

                    <div class="card-img-overlay bg-warning bg-opacity-50
                            d-flex flex-column justify-content-center text-dark">

                        <h4 class="fw-bold">
                            Bữa ăn tuyệt vời
                        </h4>

                        <p>
                            Thưởng thức hương vị đặc biệt của nhà hàng.
                        </p>

                        <a href="#menu-section" class="btn btn-light fw-bold align-self-start">
                            XEM THỰC ĐƠN
                        </a>

                    </div>

                </div>

            </div>

        </div>


        {{-- ==================================================
        CATEGORY SECTION
        ================================================== --}}
        <section class="mb-5">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Hôm nay bạn muốn ăn gì?
                    </h3>

                    <p class="text-secondary mb-0">
                        Khám phá các danh mục món ăn
                    </p>
                </div>

                <div class="d-none d-md-flex gap-2">

                    <button class="btn bg-white border rounded-circle" type="button">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <button class="btn bg-white border rounded-circle" type="button">
                        <i class="bi bi-chevron-right"></i>
                    </button>

                </div>

            </div>


           
{{-- CATEGORY CARDS --}}
<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 row-cols-xl-7 g-3">

    @forelse($categories as $category)

        <div class="col">
            <a href="#category-{{ $category->id }}"
               class="text-decoration-none text-dark">

                <div
    class="card border-0 rounded-4 shadow-sm h-100 text-center overflow-hidden category-search-card"
    data-category-name="{{ $category->name }}">

                    {{-- ẢNH DANH MỤC --}}
                    <div class="ratio ratio-4x3">

                        @if($category->image)
                            <img
                                src="{{ asset('storage/' . $category->image) }}"
                                class="w-100 h-100 object-fit-cover"
                                alt="{{ $category->name }}"
                            >
                        @else
                            <div class="bg-white d-flex align-items-center justify-content-center">
                                <i class="bi bi-egg-fried display-4 text-danger"></i>
                            </div>
                        @endif

                    </div>

                    {{-- TÊN DANH MỤC --}}
                    <div class="card-body py-3 d-flex align-items-center justify-content-center">
                        <h6 class="fw-semibold mb-0">
                            {{ $category->name }}
                        </h6>
                    </div>

                </div>
            </a>
        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-warning">
                Hiện chưa có danh mục món ăn.
            </div>
        </div>

    @endforelse

</div>
</section>


        {{-- ==================================================
        PRODUCT SECTION
        ================================================== --}}
        <section id="menu-section">

            <div class="border-top pt-4 mb-4">

                <span class="badge bg-danger rounded-pill px-3 py-2 mb-2">
                    OUR MENU
                </span>

                <h3 class="fw-bold">
                    Thực đơn nhà hàng
                </h3>

                <p class="text-secondary">
                    Lựa chọn món ăn và thức uống yêu thích của bạn.
                </p>

            </div>


            @forelse($categories as $category)

                @if($category->products->count() > 0)

                    <div class="mb-5" id="category-{{ $category->id }}">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <h4 class="fw-bold mb-0">
                                {{ $category->name }}
                            </h4>

                            <a href="#menu-section" class="text-danger text-decoration-none fw-semibold">
                                Xem tất cả
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>


                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">

             
@foreach($category->products as $product)

    <div class="col">

        <div
            class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden product-search-card"
            data-product-name="{{ $product->name }}"
            data-product-description="{{ $product->description }}"
            data-category-name="{{ $category->name }}"
        >

           
            
{{-- PRODUCT IMAGE --}}
<div class="ratio ratio-4x3 position-relative product-image
    {{ !$product->is_available ? 'is-sold-out' : '' }}">

    @if($product->image)
        <img
            src="{{ asset('storage/' . $product->image) }}"
            class="w-100 h-100"
            alt="{{ $product->name }}"
        >
    @else
        <div class="bg-white d-flex flex-column align-items-center justify-content-center">
            <i class="bi bi-image display-4 text-secondary"></i>
            <span class="text-secondary small">Chưa có ảnh</span>
        </div>
    @endif

    {{-- NHÃN HẾT MÓN --}}
    @if(!$product->is_available)
        <span class="product-soldout-badge">
            <i class="bi bi-exclamation-circle me-1"></i>
            HẾT MÓN
        </span>
    @endif

</div>


            {{-- PRODUCT INFO --}}
            <div class="card-body d-flex flex-column">

                <h5 class="card-title fw-bold mb-2">
                    {{ $product->name }}
                </h5>

                <p class="card-text text-secondary small mb-3">
                    {{ $product->description ?? 'Món ăn hấp dẫn của nhà hàng.' }}
                </p>

                <div class="mt-auto">

                    {{-- PRICE --}}
                    <h5 class="text-danger fw-bold mb-3">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </h5>

                    {{-- PRODUCT AVAILABLE --}}
                    @if($product->is_available)

                        <form
                            action="{{ route('customer.cart.add', $qrCode->qr_token) }}"
                            method="POST"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="product_id"
                                value="{{ $product->id }}"
                            >

                            <input
                                type="hidden"
                                name="quantity"
                                value="1"
                            >

                            <button
                                type="submit"
                                class="btn btn-danger rounded-pill w-100"
                            >
                                <i class="bi bi-plus-lg me-2"></i>
                                Thêm món
                            </button>
                        </form>

                    @else

                        {{-- PRODUCT OUT OF STOCK --}}
                        <button
                            type="button"
                            class="btn btn-secondary rounded-pill w-100"
                            disabled
                        >
                            <i class="bi bi-x-circle me-2"></i>
                            Hết món
                        </button>

                        <p class="text-danger small text-center mt-2 mb-0">
                            Món ăn hiện tạm thời không có sẵn.
                        </p>

                    @endif

                </div>

            </div>

        </div>

    </div>

@endforeach



                                        

                        </div>

                    </div>

                @endif

            @empty

                <div class="alert alert-warning text-center">
                    Hiện chưa có món ăn nào.
                </div>

            @endforelse

        </section>

    </main>


    {{-- ======================================================
    FOOTER
    ====================================================== --}}
    <footer class="bg-dark text-white py-4">

        <div class="container text-center">

            <h5 class="fw-bold text-danger">
                <i class="bi bi-shop me-2"></i>
                SelfRestaurant
            </h5>

            <p class="text-white-50 mb-1">
                Hệ thống nhà hàng tự phục vụ
            </p>

            <p class="small text-white-50 mb-0">
                © {{ date('Y') }} SelfRestaurant
            </p>

        </div>

    </footer>


   {{-- BOOTSTRAP JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- SEARCH MENU --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('menuSearch');

    if (!searchInput) return;

    function normalizeText(text) {
        return text
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .trim();
    }

    searchInput.addEventListener('input', function () {
        const keyword = normalizeText(this.value);

        const categoryCards = document.querySelectorAll('.category-search-card');
        const productCards = document.querySelectorAll('.product-search-card');
        const categorySections = document.querySelectorAll('#menu-section > div.mb-5');

        // Lọc sản phẩm
        productCards.forEach(function (card) {
            const name = normalizeText(card.dataset.productName || '');
            const description = normalizeText(card.dataset.productDescription || '');
            const category = normalizeText(card.dataset.categoryName || '');

            const match = !keyword ||
                name.includes(keyword) ||
                description.includes(keyword) ||
                category.includes(keyword);

            const productColumn = card.closest('.col');

            if (productColumn) {
                productColumn.classList.toggle('d-none', !match);
            }
        });

        // Ẩn danh mục không có sản phẩm phù hợp
        categorySections.forEach(function (section) {
            const visibleProducts = Array.from(
                section.querySelectorAll('.product-search-card')
            ).filter(function (card) {
                const productColumn = card.closest('.col');

                return productColumn &&
                    !productColumn.classList.contains('d-none');
            });

            section.classList.toggle(
                'd-none',
                keyword !== '' && visibleProducts.length === 0
            );
        });

        // Làm nổi bật danh mục phù hợp
        categoryCards.forEach(function (card) {
            const categoryName = normalizeText(card.dataset.categoryName || '');
            const match = keyword !== '' && categoryName.includes(keyword);

            card.classList.toggle('border', match);
            card.classList.toggle('border-danger', match);
            card.classList.toggle('border-3', match);
        });
    });
});
</script>

</body>
</html>