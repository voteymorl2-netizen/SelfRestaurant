
@extends('layouts.admin')

@section('title', 'Báo cáo hết món')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Báo cáo hết món</h3>
        <p class="text-muted mb-0">
            Tiếp nhận và xử lý báo cáo hết món từ Chef
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Danh sách báo cáo từ Chef
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Tên món</th>
                            <th>Chef báo cáo</th>
                            <th>Lý do</th>
                            <th>Ngày báo cáo</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($reports as $report)

                            <tr>
                                <td>
                                    {{ $reports->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $report->product->name ?? 'Sản phẩm đã xóa' }}
                                </td>

                                <td>
                                    {{ $report->reporter->name ?? 'Không xác định' }}
                                </td>

                                <td style="min-width:200px">
                                    {{ $report->reason }}
                                </td>

                                <td>
                                    {{ $report->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    @if($report->status === 'Pending')
                                        <span class="badge bg-warning text-dark">
                                            Chờ xác nhận
                                        </span>
                                    @elseif($report->status === 'Notified')
                                        <span class="badge bg-success">
                                            Đã xác nhận hết món
                                        </span>
                                    @elseif($report->status === 'Rejected')
                                        <span class="badge bg-danger">
                                            Đã từ chối
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $report->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    @if($report->status === 'Pending' && $report->product)

                                        <div class="d-flex justify-content-center gap-2">

                                            <form method="POST"
                                                  action="{{ route('admin.out-of-stock-reports.notify', $report->id) }}"
                                                  onsubmit="return confirm('Xác nhận món này đã hết hàng?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">
                                                    <i class="bi bi-check-circle"></i>
                                                    Xác nhận
                                                </button>

                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.out-of-stock-reports.reject', $report->id) }}"
                                                  onsubmit="return confirm('Bạn có chắc muốn từ chối báo cáo?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="bi bi-x-circle"></i>
                                                    Từ chối
                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        <span class="text-muted small">
                                            Đã xử lý
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    Chưa có báo cáo hết món nào.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $reports->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
