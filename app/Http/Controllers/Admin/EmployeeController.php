<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EmployeeController extends Controller
{
    // Danh sách nhân viên
    public function index(Request $request): View
    {
        $query = User::with('role')
            ->whereHas('role', function ($q) {
                $q->whereIn('name', ['Staff', 'Chef']);
            });

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        $employees = $query->latest()->paginate(10);

        return view('admin.employees.index', compact('employees'));
    }

    // Hiển thị form thêm nhân viên
    public function create(): View
    {
        $roles = Role::whereIn('name', ['Staff', 'Chef'])->get();

        return view('admin.employees.create', compact('roles'));
    }

    // Lưu nhân viên mới
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->whereIn('name', ['Staff', 'Chef']),
            ],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã tồn tại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò không hợp lệ.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Thêm nhân viên thành công!');
    }

    // Hiển thị form sửa nhân viên
    public function edit($id): View
    {
        $employee = User::whereHas('role', function ($query) {
            $query->whereIn('name', ['Staff', 'Chef']);
        })->findOrFail($id);

        $roles = Role::whereIn('name', ['Staff', 'Chef'])->get();

        return view('admin.employees.edit', compact('employee', 'roles'));
    }

    // Cập nhật thông tin nhân viên
    public function update(Request $request, $id): RedirectResponse
    {
        $employee = User::whereHas('role', function ($query) {
            $query->whereIn('name', ['Staff', 'Chef']);
        })->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->whereIn('name', ['Staff', 'Chef']),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã tồn tại.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò không hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        // Không nhập mật khẩu mới thì giữ mật khẩu cũ
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $employee->update($validated);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Cập nhật nhân viên thành công!');
    }
    // Khóa / Mở khóa nhân viên
public function toggleStatus($id): RedirectResponse
{
    $employee = User::whereHas('role', function ($query) {
        $query->whereIn('name', ['Staff', 'Chef']);
    })->findOrFail($id);

    // Đảo trạng thái tài khoản
    $employee->is_active = !$employee->is_active;
    $employee->save();

    $message = $employee->is_active
        ? 'Mở khóa tài khoản nhân viên thành công!'
        : 'Khóa tài khoản nhân viên thành công!';

    return redirect()
        ->route('admin.employees.index')
        ->with('success', $message);
}

}
