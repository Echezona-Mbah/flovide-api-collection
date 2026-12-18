<?php

namespace Tests\Unit;

use App\Models\Admin;
use Tests\TestCase;

class AdminPermissionTest extends TestCase
{
    public function test_super_admin_always_has_permission(): void
    {
        $admin = new Admin(['role' => 'Super Admin']);

        $this->assertTrue($admin->hasPermission('manage_transactions'));
    }

    public function test_custom_permissions_override_role_defaults(): void
    {
        $admin = new Admin(['role' => 'Operations Manager']);
        $admin->permissions = ['view_transactions'];

        $this->assertTrue($admin->hasPermission('view_transactions'));
        $this->assertFalse($admin->hasPermission('manage_transactions'));
        $this->assertFalse($admin->hasPermission('view_dashboard'));
    }

    public function test_admin_without_custom_permissions_uses_role_defaults(): void
    {
        $admin = new Admin(['role' => 'Operations Manager']);

        $this->assertTrue($admin->hasPermission('view_transactions'));
        $this->assertFalse($admin->hasPermission('manage_admin_permissions'));
    }
}
