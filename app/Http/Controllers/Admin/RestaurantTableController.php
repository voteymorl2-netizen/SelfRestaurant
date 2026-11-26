<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;

class RestaurantTableController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Danh sách bàn ăn
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = RestaurantTable::query();

        // Tìm kiếm theo mã bàn
        if ($request->filled('keyword')) {
            $query->where(
                'table_number',
                'like',
                '%' . $request->keyword . '%'
            );
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tables = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.restaurant_tables.index', compact('tables'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form thêm bàn ăn
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.restaurant_tables.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Lưu bàn ăn và tạo QR Code
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                'unique:restaurant_tables,table_number',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
            'status' => [
                'required',
                Rule::in([
                    'Available',
                    'Occupied',
                    'Reserved',
                    'Maintenance',
                ]),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'table_number.required' => 'Vui lòng nhập mã bàn.',
            'table_number.unique' => 'Mã bàn này đã tồn tại.',
            'table_number.max' => 'Mã bàn không được vượt quá 20 ký tự.',
            'capacity.required' => 'Vui lòng nhập sức chứa.',
            'capacity.integer' => 'Sức chứa phải là số nguyên.',
            'capacity.min' => 'Sức chứa tối thiểu là 1 người.',
            'capacity.max' => 'Sức chứa tối đa là 100 người.',
            'status.required' => 'Vui lòng chọn trạng thái bàn.',
            'status.in' => 'Trạng thái bàn không hợp lệ.',
        ]);

        $qrImagePath = null;

        try {
            DB::transaction(function () use ($validated, &$qrImagePath) {

                // 1. Tạo bàn ăn
                $table = RestaurantTable::create($validated);

                // 2. Tạo token riêng cho bàn
                $token = Str::random(60);

                // 3. Tạo đường dẫn menu khách hàng
                $menuUrl = route('customer.menu', [
                    'token' => $token,
                ]);

                // 4. Tạo QR Code dạng SVG, không cần Imagick
                $qrImage = QrCodeGenerator::format('svg')
                    ->size(400)
                    ->margin(2)
                    ->errorCorrection('H')
                    ->generate($menuUrl);

                // 5. Lưu ảnh QR Code
                $qrImagePath = 'qrcodes/' . $token . '.svg';

                Storage::disk('public')->put(
                    $qrImagePath,
                    $qrImage
                );

                // 6. Lưu thông tin QR Code vào database
                QrCode::create([
                    'restaurant_table_id' => $table->id,
                    'qr_token' => $token,
                    'qr_image_url' => $qrImagePath,
                    'is_active' => true,
                ]);
            });
        } catch (\Throwable $e) {

            // Nếu xảy ra lỗi thì xóa file QR đã tạo
            if ($qrImagePath) {
                Storage::disk('public')->delete($qrImagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.restaurant-tables.index')
            ->with('success', 'Thêm bàn ăn và tạo QR Code thành công!');
    }

    /*
    |--------------------------------------------------------------------------
    | Chi tiết bàn ăn
    |--------------------------------------------------------------------------
    */
    public function show(RestaurantTable $restaurantTable)
    {
        $restaurantTable->load([
            'qrCode',
            'carts',
            'orders',
        ]);

        return view('admin.restaurant_tables.show', [
            'table' => $restaurantTable,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Form chỉnh sửa bàn ăn
    |--------------------------------------------------------------------------
    */
    public function edit(RestaurantTable $restaurantTable)
    {
        return view('admin.restaurant_tables.edit', [
            'table' => $restaurantTable,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cập nhật bàn ăn
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, RestaurantTable $restaurantTable)
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('restaurant_tables', 'table_number')
                    ->ignore($restaurantTable->id),
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
            'status' => [
                'required',
                Rule::in([
                    'Available',
                    'Occupied',
                    'Reserved',
                    'Maintenance',
                ]),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'table_number.required' => 'Vui lòng nhập mã bàn.',
            'table_number.unique' => 'Mã bàn này đã tồn tại.',
            'table_number.max' => 'Mã bàn không được vượt quá 20 ký tự.',
            'capacity.required' => 'Vui lòng nhập sức chứa.',
            'capacity.integer' => 'Sức chứa phải là số nguyên.',
            'capacity.min' => 'Sức chứa tối thiểu là 1 người.',
            'capacity.max' => 'Sức chứa tối đa là 100 người.',
            'status.required' => 'Vui lòng chọn trạng thái bàn.',
            'status.in' => 'Trạng thái bàn không hợp lệ.',
        ]);

        $restaurantTable->update($validated);

        return redirect()
            ->route('admin.restaurant-tables.index')
            ->with('success', 'Cập nhật bàn ăn thành công!');
    }

    /*
    |--------------------------------------------------------------------------
    | Xóa bàn ăn
    |--------------------------------------------------------------------------
    */
    public function destroy(RestaurantTable $restaurantTable)
    {
        // Không cho xóa bàn nếu có đơn hàng hoặc giỏ hàng liên quan
        if (
            $restaurantTable->orders()->exists() ||
            $restaurantTable->carts()->exists()
        ) {
            return redirect()
                ->route('admin.restaurant-tables.index')
                ->with(
                    'error',
                    'Không thể xóa bàn vì đang có đơn hàng hoặc giỏ hàng liên quan!'
                );
        }

        $qrImagePath = null;

        DB::transaction(function () use ($restaurantTable, &$qrImagePath) {

            // Lấy thông tin QR Code của bàn
            $qrCode = $restaurantTable->qrCode;

            if ($qrCode) {
                $qrImagePath = $qrCode->qr_image_url;

                // Xóa bản ghi QR Code
                $qrCode->delete();
            }

            // Xóa bàn ăn
            $restaurantTable->delete();
        });

        // Chỉ xóa file sau khi transaction thành công
        if ($qrImagePath) {
            Storage::disk('public')->delete($qrImagePath);
        }

        return redirect()
            ->route('admin.restaurant-tables.index')
            ->with('success', 'Xóa bàn ăn thành công!');
    }
}
