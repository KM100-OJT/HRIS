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

    public function test_owner_and_hr_admin_see_interactive_system_tour_on_admin_panel(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole(RoleName::Owner->value);

        $hr = User::factory()->create();
        $hr->assignRole(RoleName::HrAdmin->value);

        $this->actingAs($owner)
            ->get('/admin')
            ->assertOk()
            ->assertSee('km100-tour-trigger')
            ->assertSee('km100-system-tour')
            ->assertSee('Multi-Company Overview')
            ->assertDontSee('Employee Self-Service Portal & Closing');

        $this->actingAs($hr)
            ->get('/admin')
            ->assertOk()
            ->assertSee('km100-tour-trigger')
            ->assertSee('km100-system-tour');
    }

    public function test_employee_sees_portal_tour_and_not_admin_system_tour(): void
    {
        $employee = User::factory()->create();
        $employee->assignRole(RoleName::Employee->value);

        $this->actingAs($employee)
            ->get('/portal')
            ->assertOk()
            ->assertDontSee('km100-system-tour')
            ->assertSee('km100-portal-tour-trigger')
            ->assertSee('km100-portal-tour')
            ->assertSee('Employee Self-Service Portal');
    }
}
