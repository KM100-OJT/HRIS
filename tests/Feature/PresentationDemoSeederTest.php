<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\DailyTimeRecord;
use App\Models\DisciplinaryRecord;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\EmployeeIdIssuance;
use App\Models\EmployeeLoan;
use App\Models\EmployeePerformanceRanking;
use App\Models\JobApplicant;
use App\Models\JobPosting;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\PayrollRun;
use App\Models\TrainingProgram;
use App\Models\User;
use Database\Seeders\PresentationDemoSeeder;
use Database\Seeders\ProductionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresentationDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_presentation_demo_seeder_populates_idempotent_demo_records_across_all_entities(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::factory()->create();
        $owner->assignRole(RoleName::Owner->value);

        $this->seed(ProductionSeeder::class);
        $this->seed(PresentationDemoSeeder::class);

        // Run a second time to verify idempotency
        $this->seed(PresentationDemoSeeder::class);

        $this->assertSame(6, Employee::withoutGlobalScopes()->where('employee_number', 'like', 'DEMO-%')->count());
        $this->assertSame(6, EmployeeIdIssuance::query()->count());
        $this->assertSame(42, DailyTimeRecord::withoutGlobalScopes()->count());
        $this->assertSame(6, EmployeeDocument::withoutGlobalScopes()->count());
        $this->assertSame(5, EmployeeLoan::withoutGlobalScopes()->count());
        $this->assertSame(5, LeaveRequest::withoutGlobalScopes()->count());
        $this->assertSame(5, OvertimeRequest::withoutGlobalScopes()->count());
        $this->assertSame(5, PayrollRun::withoutGlobalScopes()->count());
        $this->assertSame(5, Announcement::withoutGlobalScopes()->count());
        $this->assertSame(5, DisciplinaryRecord::withoutGlobalScopes()->count());
        $this->assertSame(5, TrainingProgram::withoutGlobalScopes()->count());
        $this->assertSame(6, EmployeePerformanceRanking::withoutGlobalScopes()->count());
        $this->assertSame(5, JobPosting::withoutGlobalScopes()->count());
        $this->assertSame(5, JobApplicant::withoutGlobalScopes()->count());
        $this->assertDatabaseHas('users', [
            'email' => 'employee.demo@km100group.ph',
        ]);
    }
}
