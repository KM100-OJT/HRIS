<?php

namespace Tests\Feature;

use App\Enums\CivilStatus;
use App\Enums\EmploymentStatus;
use App\Enums\EntityCode;
use App\Enums\Gender;
use App\Enums\RoleName;
use App\Filament\Resources\PerformanceEvaluations\Pages\CreatePerformanceEvaluation;
use App\Models\Employee;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PerformanceEvaluationTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_selecting_employee_or_kpi_template_dynamically_populates_criteria_and_score(): void
    {
        Role::findOrCreate(RoleName::Owner->value, 'web');

        $redGoose = Entity::factory()->create([
            'code' => EntityCode::RedGoose->value,
            'name' => 'Red Goose',
            'short_name' => 'Red Goose',
        ]);

        $owner = User::factory()->create(['entity_id' => $redGoose->id]);
        $owner->assignRole(RoleName::Owner->value);

        $employee = Employee::create([
            'entity_id' => $redGoose->id,
            'employee_number' => 'RG-KPI-001',
            'first_name' => 'Carlo',
            'last_name' => 'Bautista',
            'birthdate' => '1994-01-01',
            'sex' => Gender::Male,
            'civil_status' => CivilStatus::Single,
            'email' => 'carlo.kpi@example.com',
            'employment_status' => EmploymentStatus::Regular,
            'date_hired' => '2024-01-01',
            'basic_salary' => 26000,
        ]);

        $this->actingAs($owner);

        $component = Livewire::test(CreatePerformanceEvaluation::class)
            ->fillForm([
                'employee_id' => $employee->id,
            ])
            ->assertSet('data.kpi_template', 'redgoose')
            ->assertSet('data.score', 85);

        $criteriaJson = json_encode($component->get('data.criteria'));
        $this->assertStringContainsString('Guest Service', (string) $criteriaJson);

        $component->fillForm([
            'kpi_template' => 'stc',
        ]);

        $stcJson = json_encode($component->get('data.criteria'));
        $this->assertStringContainsString('TESDA Competency Delivery', (string) $stcJson);
    }
}
