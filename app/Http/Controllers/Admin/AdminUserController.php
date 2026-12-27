<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    private const PERMISSIONS = [
        'content.manage', 'gallery.manage', 'inquiries.manage',
        'analytics.view', 'settings.manage', 'users.manage',
    ];

    public function index(): View
    {
        $users = AdminUser::orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new AdminUser(), 'availablePermissions' => self::PERMISSIONS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['password'] = Hash::make($data['password']);
        AdminUser::create($data);
        return redirect()->route('admin.users.index')->with('success', 'Administrator account created.');
    }

    public function edit(AdminUser $user): View
    {
        return view('admin.users.form', ['user' => $user, 'availablePermissions' => self::PERMISSIONS]);
    }

    public function update(Request $request, AdminUser $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Administrator account updated.');
    }

    private function validated(Request $request, ?AdminUser $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('admin_users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:12', 'max:200'],
            'role' => ['required', Rule::in(['super_admin', 'editor'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(self::PERMISSIONS)],
            'is_active' => ['nullable', 'boolean'],
        ]) + [
            'permissions' => $request->input('permissions', []),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
