<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPermissionController extends Controller
{
    public function edit(Admin $admin)
    {
        $this->ensureSuperAdmin();

        $permissions = $this->permissionCatalog();
        $selectedPermissions = $admin->isSuperAdmin()
            ? $permissions
            : ($admin->permissions ?? $this->rolePermissions($admin));

        $permissionGroups = collect($permissions)
            ->groupBy(fn (string $permission) => str_starts_with($permission, 'view_')
                ? 'View access'
                : 'Manage access')
            ->map(fn ($group) => $group->map(fn (string $permission) => [
                'key' => $permission,
                'label' => Str::headline($permission),
            ])->values());

        return view('admin.admin_permissions', [
            'admin' => $admin,
            'permissionGroups' => $permissionGroups,
            'selectedPermissions' => $selectedPermissions,
            'usingCustomPermissions' => $admin->permissions !== null,
        ]);
    }

    public function update(Request $request, Admin $admin)
    {
        $actor = $this->ensureSuperAdmin();
        abort_if($admin->isSuperAdmin(), 403, 'Super Admin access cannot be restricted from this screen.');

        $allowedPermissions = $this->permissionCatalog();
        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in($allowedPermissions)],
        ]);
        $selectedPermissions = array_values(array_unique($validated['permissions'] ?? []));

        DB::transaction(function () use ($admin, $actor, $request, $selectedPermissions) {
            $target = Admin::query()->lockForUpdate()->findOrFail($admin->id);
            abort_if($target->isSuperAdmin(), 403, 'Super Admin access cannot be restricted from this screen.');

            $target->permissions = $selectedPermissions;
            $target->save();

            AdminActivityLog::create([
                'admin_id' => $actor->id,
                'activity' => "Updated access permissions for {$target->email}",
                'ip_address' => $request->ip() ?? 'unknown',
                'device' => $request->userAgent() ?? 'Unknown device',
            ]);
        });

        return redirect()
            ->route('admin.permissions.edit', $admin->id)
            ->with('success', "Permissions updated for {$admin->name}.");
    }

    private function ensureSuperAdmin(): Admin
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->isSuperAdmin(), 403, 'Only a Super Admin can manage administrator permissions.');

        return $admin;
    }

    private function permissionCatalog(): array
    {
        return collect(config('admin_permissions', []))
            ->flatten()
            ->filter(fn ($permission) => is_string($permission)
                && $permission !== '*'
                && $permission !== 'manage_admin_permissions')
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    private function rolePermissions(Admin $admin): array
    {
        $permissionsByRole = config('admin_permissions', []);

        return $permissionsByRole[$admin->permissionRoleName()] ?? [];
    }
}
