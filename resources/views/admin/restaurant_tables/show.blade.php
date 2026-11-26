
@extends('layouts.admin')

@section('title', 'Chi tiết bàn ăn')

@section('content')
<div class="container-fluid py-3">

    {{-- Tiêu đề --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Chi tiết bàn ăn</h3>
            <p class="text-muted mb-0">
                Thông tin và mã QR của bàn ăn
            </p>
        </div>

        <a href="{{ route('admin.restaurant-tables.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="row g-4">

        {{-- Thông tin bàn ăn --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-table"></i>
                        Thông tin bàn ăn
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-bordered align-middle">
                        <tr>
                            <th width="40%">Mã bàn</th>
                            <td class="fw-bold">
                                {{ $table->table_number }}
                            </td>
                        </tr>

                        <tr>
                            <th>Sức chứa</th>
                            <td>{{ $table->capacity }} người</td>
                        </tr>

                        <tr>
                            <th>Trạng thái</th>
                            <td>
                                @if($table->status == 'Available')
                                    <span class="badge bg-success">Còn trống</span>
                                @elseif($table->status == 'Occupied')
                                    <span class="badge bg-danger">Đang sử dụng</span>
                                @elseif($table->status == 'Reserved')
                                    <span class="badge bg-warning text-dark">Đã đặt trước</span>
                                @else
                                    <span class="badge bg-secondary">Bảo trì</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Mô tả</th>
                            <td>{{ $table->description ?: 'Chưa có mô tả' }}</td>
                        </tr>

                        <tr>
                            <th>Ngày tạo</th>
                            <td>{{ $table->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('admin.restaurant-tables.edit', $table->id) }}"
                       class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Sửa bàn ăn
                    </a>
                </div>
            </div>
        </div>

        {{-- QR Code --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-qr-code"></i>
                        QR Code bàn ăn
                    </h5>
                </div>

                <div class="card-body text-center">

                    @if($table->qrCode && $table->qrCode->is_active)

                        @if($table->qrCode->qr_image_url)
                            <img
                                src="{{ asset('storage/' . $table->qrCode->qr_image_url) }}"
                                alt="QR Code bàn {{ $table->table_number }}"
                                class="img-fluid border rounded p-2 mb-3"
                                style="width: 280px;"
                                id="qrCodeImage"
                            >

                            <p class="fw-bold mb-1">
                                Bàn {{ $table->table_number }}
                            </p>

                            <p class="text-muted small">
                                Quét mã QR để truy cập menu của bàn ăn.
                            </p>

                            <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                                <a
                                    href="{{ asset('storage/' . $table->qrCode->qr_image_url) }}"
                                    download="QR-{{ $table->table_number }}.png"
                                    class="btn btn-primary">
                                    <i class="bi bi-download"></i>
                                    Tải QR Code
                                </a>

                                <button
                                    type="button"
                                    onclick="printQRCode()"
                                    class="btn btn-success">
                                    <i class="bi bi-printer"></i>
                                    In QR Code
                                </button>
                            </div>

                        @else
                            <div class="py-4">
                                <i class="bi bi-qr-code display-1 text-muted"></i>
                                <p class="text-warning mt-3 mb-0">
                                    QR Token đã tồn tại nhưng chưa có ảnh PNG.
                                </p>
                                <small class="text-muted">
                                    Cần tạo ảnh QR từ token trước khi tải hoặc in.
                                </small>
                            </div>
                        @endif

                    @else
                        <div class="py-4">
                            <i class="bi bi-qr-code display-1 text-muted"></i>
                            <p class="text-danger mt-3 mb-0">
                                Bàn ăn chưa có QR Code hoặc QR Code đã bị vô hiệu hóa.
                            </p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Script in QR Code --}}
<script>
    function printQRCode() {
        const qrImage = document.getElementById('qrCodeImage');

        if (!qrImage) {
            alert('Không tìm thấy ảnh QR Code!');
            return;
        }

        const printWindow = window.open('', '_blank');

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>QR Code - {{ $table->table_number }}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        text-align: center;
                        padding: 30px;
                    }

                    img {
                        width: 300px;
                        height: 300px;
                    }

                    h2 {
                        margin-top: 15px;
                    }
                </style>
            </head>
            <body>
                <h2>Bàn {{ $table->table_number }}</h2>
                <img src="${qrImage.src}" alt="QR Code">
                <p>Quét mã QR để xem menu</p>

                <script>
                    window.onload = function () {
                        window.print();
                    };
                <\/script>
            </body>
            </html>
        `);

        printWindow.document.close();
    }
</script>
@endsection
