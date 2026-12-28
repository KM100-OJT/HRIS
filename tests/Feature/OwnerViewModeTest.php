<?php

namespace Tests\Feature;

use App\Enums\CivilStatus;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\RoleName;
use App\Livewire\OwnerViewModeToggle;
use App\Models\Employee;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OwnerViewModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([RoleName::Owner, RoleName::HrAdmin, RoleName::Employee, RoleName::AttendanceKiosk] as $role) {
            Role::findOrCreate($role->value, 'web');
        }
    }

    public function test_owner_can_toggle_view_mode_and_it_blocks_write_abilities(): void
    {
        $entity = Entity::factory()->create();
        $owner = User::factory()->create(['entity_id' => $entity->id]);
        $owner->assignRole(RoleName::Owner->value);

        $employee = Employee::create([
            'entity_id' => $entity->id,
            'employee_number' => 'VIEW-EMP-001',
            'first_name' => 'View',
            'last_name' => 'Tester',
            'birthdate' => '1995-01-01',
            'sex' => Gender::Male,
            'civil_status' => CivilStatus::Single,
            'email' => 'view.tester@example.com',
            'employment_status' => EmploymentStatus::Regular,
            'date_hired' => '2024-01-01',
            'basic_salary' => 25000,
        ]);

        $this->actingAs($owner);

        // Full access by default
        $this->assertTrue(Gate::forUser($owner)->allows('create', Employee::class));
        $this->assertTrue(Gate::forUser($owner)->allows('update', $employee));
        $this->assertTrue(Gate::forUser($owner)->allows('delete', $employee));

        // Toggle View Mode ON
        Livewire::test(OwnerViewModeToggle::class)
            ->assertSee('View Mode')
            ->call('toggle')
            ->assertSet('isViewMode', true);

        $this->assertTrue((bool) session('owner_view_mode'));
        $this->assertTrue(Gate::forUser($owner)->allows('viewAny', Employee::class));
        $this->assertTrue(Gate::forUser($owner)->allows('view', $employee));
        $this->assertFalse(Gate::forUser($owner)->allows('create', Employee::class));
        $this->assertFalse(Gate::forUser($owner)->allows('update', $employee));
        $this->assertFalse(Gate::forUser($owner)->allows('delete', $employee));

        $this->get('/admin/employees/create')->assertForbidden();
        $this->get("/admin/employees/{$employee->id}")->assertOk();

        // Toggle View Mode OFF
        Livewire::test(OwnerViewModeToggle::class)
            ->assertSee('View Only')
            ->call('toggle')
            ->assertSet('isViewMode', false);

        $this->assertFalse((bool) session('owner_view_mode'));
        $this->assertTrue(Gate::forUser($owner)->allows('create', Employee::class));
    }

    public function test_hr_admin_does_not_see_owner_view_mode_toggle(): void
    {
        $hr = User::factory()->create();
        $hr->assignRole(RoleName::HrAdmin->value);

        $this->actingAs($hr);

        Livewire::test(OwnerViewModeToggle::class)
            ->assertDontSee('View Mode')
            ->assertDontSee('View Only');
    }
}
