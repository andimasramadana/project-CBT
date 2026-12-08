<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CafeStaffController extends Controller
{
    public function index(): View
    {
        $staff = User::query()->where('role', User::ROLE_CAFE_STAFF)->orderBy('name')->paginate(20);

        return view('admin.cafe-staff.index', compact('staff'));
    }

    public function create(): View
    {
        return view('admin.cafe-staff.form', ['cafeStaff' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create([...$validated, 'role' => User::ROLE_CAFE_STAFF]);

        return to_route('admin.cafe-staff.index')->with('status', 'Akun penjaga kafe berhasil dibuat.');
    }

    public function edit(User $cafeStaff): View
    {
        abort_unless($cafeStaff->isCafeStaff(), 404);

        return view('admin.cafe-staff.form', compact('cafeStaff'));
    }

    public function update(Request $request, User $cafeStaff): RedirectResponse
    {
        abort_unless($cafeStaff->isCafeStaff(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($cafeStaff)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $cafeStaff->update($validated);

        return to_route('admin.cafe-staff.index')->with('status', 'Akun penjaga kafe berhasil diperbarui.');
    }

    public function destroy(User $cafeStaff): RedirectResponse
    {
        abort_unless($cafeStaff->isCafeStaff(), 404);
        $cafeStaff->delete();

        return to_route('admin.cafe-staff.index')->with('status', 'Akun penjaga kafe berhasil dihapus.');
    }
}
