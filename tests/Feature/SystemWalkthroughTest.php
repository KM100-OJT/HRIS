<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SystemWalkthroughTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([RoleName::Owner, RoleName::HrAdmin, RoleName::Employee, RoleName::AttendanceKiosk] as $role) {
            Role::findOrCreate($role->value, 'web');
        }
    }

    public function test_owner_and_hr_admin_can_access_system_walkthrough_page(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(RoleName::Owner->value);

        $hr = User::factory()->create();
        $hr->assignRole(RoleName::HrAdmin->value);

        $this->actingAs($owner)
            ->get('/admin/system-walkthrough')
            ->assertOk()
            ->assertSee('System Presentation Walkthrough')
            ->assertSee('Opening &amp; Multi-Company Overview', false)
            ->assertSee('Employee Portal &amp; Closing', false);

        $this->actingAs($hr)
            ->get('/admin/system-walkthrough')
            ->assertOk()
            ->assertSee('System Presentation Walkthrough');
    }

    public function test_employee_cannot_access_system_walkthrough_page(): void
    {
        $employee = User::factory()->create();
        $employee->assignRole(RoleName::Employee->value);

        $this->actingAs($employee)
            ->get('/admin/system-walkthrough')
            ->assertForbidden();
    }
}
