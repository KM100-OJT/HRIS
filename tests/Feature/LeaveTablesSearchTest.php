<?php

namespace Tests\Feature;

use App\Enums\CivilStatus;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\RoleName;
use App\Filament\Resources\LeaveCredits\Pages\ListLeaveCredits;
use App\Filament\Resources\LeaveRequests\Pages\ListLeaveRequests;
use App\Models\Employee;
use App\Models\Entity;
use App\Models\LeaveCredit;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LeaveTablesSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_searching_and_sorting_employee_full_name_in_leave_tables_works_without_sql_error(): void
    {
        Role::findOrCreate(RoleName::Owner->value, 'web');
        $entity = Entity::factory()->create();
        $owner = User::factory()->create(['entity_id' => $entity->id]);
        $owner->assignRole(RoleName::Owner->value);

        $employee = Employee::create([
            'entity_id' => $entity->id,
            'employee_number' => 'LV-SEARCH-001',
            'first_name' => 'Miguel',
            'last_name' => 'Santos',
            'birthdate' => '1994-06-15',
            'sex' => Gender::Male,
            'civil_status' => CivilStatus::Single,
            'email' => 'miguel.search@example.com',
            'employment_status' => EmploymentStatus::Regular,
            'date_hired' => '2024-01-01',
            'basic_salary' => 30000,
        ]);

        $leaveType = LeaveType::withoutEntityScope()->create([
            'code' => 'VL',
            'name' => 'Vacation Leave',
            'default_credit_days' => 15,
            'is_paid' => true,
            'is_active' => true,
        ]);

        LeaveCredit::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'year' => 2026,
            'allocated_days' => 15,
            'used_days' => 0,
            'pending_days' => 0,
            'remaining_days' => 15,
        ]);

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => '2026-12-29',
            'end_date' => '2026-12-29',
            'number_of_days' => 1,
            'reason' => 'Test leave search',
            'status' => 'pending',
        ]);

        $this->actingAs($owner);

        Livewire::test(ListLeaveCredits::class)
            ->searchTable('Miguel')
            ->sortTable('employee.full_name', 'asc')
            ->assertOk()
            ->assertSee('Miguel Santos');

        Livewire::test(ListLeaveRequests::class)
            ->searchTable('Miguel')
            ->sortTable('employee.full_name', 'asc')
            ->assertOk()
            ->assertSee('Miguel Santos');
    }
}
