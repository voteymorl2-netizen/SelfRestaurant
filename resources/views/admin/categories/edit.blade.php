
@extends('layouts.admin')

@section('title', 'Sửa danh mục')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Sửa danh mục</h3>
            <p class="text-muted mb-0">Cập nhật thông tin danh mục</p>
        </div>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.categories.update', $category->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Tên danh mục --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tên danh mục <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $category->name) }}">

                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Trạng thái --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>

                        <select name="is_active"
                                class="form-select @error('is_active') is-invalid @enderror">
                            <option value="1"
                                {{ old('is_active', (int) $category->is_active) == 1 ? 'selected' : '' }}>
                                Active - Hoạt động
                            </option>

                            <option value="0"
                                {{ old('is_active', (int) $category->is_active) == 0 ? 'selected' : '' }}>
                                Inactive - Ngừng hoạt động
                            </option>
                        </select>

                        @error('is_active')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Hình ảnh --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Hình ảnh danh mục</label>

                        <input type="file"
                               name="image"
                               id="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="text-muted">
                            Để trống nếu muốn giữ hình ảnh hiện tại.
                        </small>

                        @error('image')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <div class="mt-3">
                            <p class="small text-muted mb-2">Hình ảnh xem trước:</p>

                            <img id="preview"
                                 src="{{ $category->image ? asset('storage/' . $category->image) : '' }}"
                                 alt="Hình ảnh danh mục"
                                 style="width:150px;height:120px;object-fit:cover;border-radius:8px;{{ $category->image ? '' : 'display:none;' }}">
                        </div>
                    </div>

                    {{-- Mô tả --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Mô tả</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-light border">
                        Hủy
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Cập nhật
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
@endpush
