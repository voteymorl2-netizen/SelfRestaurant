<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách sản phẩm
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // Lọc theo danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo trạng thái
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_available', $request->status);
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    // 2. Hiển thị form thêm sản phẩm
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    // 3. Lưu sản phẩm mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'name' => ['required', 'string', 'max:150', 'unique:products,name'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không hợp lệ hoặc đã ngừng hoạt động.',
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'name.unique' => 'Tên món ăn đã tồn tại.',
            'name.max' => 'Tên món ăn không được vượt quá 150 ký tự.',
            'price.required' => 'Vui lòng nhập giá món ăn.',
            'price.numeric' => 'Giá món ăn phải là số.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Chỉ chấp nhận JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Hình ảnh không được vượt quá 2MB.',
            'is_available.required' => 'Vui lòng chọn trạng thái.',
        ]);

        // Upload hình ảnh
        if ($request->hasFile('image')) {
    $validated['image'] = $request->file('image')
        ->store('products', 'public');
}

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Thêm món ăn thành công!');
    }

    // 4. Hiển thị chi tiết sản phẩm
    public function show(Product $product)
    {
        $product->load('category');

        return view('admin.products.show', compact('product'));
    }

    // 5. Hiển thị form sửa sản phẩm
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // 6. Cập nhật sản phẩm
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => [
    'required',
    'integer',
    'exists:categories,id',
    Rule::exists('categories', 'id')->where(function ($query) use ($product) {
        $query->where('is_active', true)
              ->orWhere('id', $product->category_id);
    }),
],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('products', 'name')->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không hợp lệ hoặc đã ngừng hoạt động.',
            'name.required' => 'Vui lòng nhập tên món ăn.',
            'name.unique' => 'Tên món ăn đã tồn tại.',
            'price.required' => 'Vui lòng nhập giá món ăn.',
            'price.numeric' => 'Giá món ăn phải là số.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Chỉ chấp nhận JPG, JPEG, PNG hoặc WEBP.',
            'image.max' => 'Hình ảnh không được vượt quá 2MB.',
            'is_available.required' => 'Vui lòng chọn trạng thái.',
        ]);

        // Nếu chọn hình ảnh mới thì upload hình ảnh mới
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        } else {
            // Giữ lại hình ảnh cũ
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật món ăn thành công!');
    }

    // 7. Xóa sản phẩm
    public function destroy(Product $product)
    {
        // Chưa xóa file ảnh ở bước này để tránh mất ảnh
        // đang được tham chiếu ở dữ liệu khác.
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa món ăn thành công!');
    }
}
