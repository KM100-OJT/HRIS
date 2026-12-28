<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\CivilStatus;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\RequestStatus;
use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\DailyTimeRecord;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Entity;
use App\Models\LeaveCredit;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\PayrollRun;
use App\Models\Position;
use App\Models\SalaryAllowance;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\EmployeeIdCardService;
use App\Services\PayrollComputationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class PresentationDemoSeeder extends Seeder
{
    public function run(): void
    {
        $entities = Entity::query()->where('is_active', true)->get()->keyBy('code');

        if ($entities->isEmpty()) {
            return;
        }

        $issuer = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', [RoleName::Owner->value, RoleName::HrAdmin->value]))
            ->first();

        $portalUser = User::query()->firstOrCreate(
            ['email' => 'employee.demo@km100group.ph'],
            [
                'name' => 'Miguel Santos (Demo Employee)',
                'password' => Hash::make('Password123!'),
                'entity_id' => $entities->get('STC')?->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $portalUser->syncRoles([RoleName::Employee->value]);

        $demoProfiles = [
            [
                'entity_code' => 'STC',
                'employee_number' => 'DEMO-STC-001',
                'email' => 'employee.demo@km100group.ph',
                'user_id' => $portalUser->id,
                'first_name' => 'Miguel',
                'middle_name' => 'Reyes',
                'last_name' => 'Santos',
                'sex' => Gender::Male,
                'birthdate' => '1994-06-15',
                'salary' => 32000.00,
                'address' => 'Diliman, Quezon City',
            ],
            [
                'entity_code' => 'KNOAH',
                'employee_number' => 'DEMO-KNOAH-001',
                'email' => 'demo.knoah@km100group.ph',
                'user_id' => null,
                'first_name' => 'Andrea',
                'middle_name' => 'Cruz',
                'last_name' => 'Villanueva',
                'sex' => Gender::Female,
                'birthdate' => '1995-09-22',
                'salary' => 28000.00,
                'address' => 'Lahug, Cebu City',
            ],
            [
                'entity_code' => 'REDGOOSE',
                'employee_number' => 'DEMO-RG-001',
                'email' => 'demo.redgoose@km100group.ph',
                'user_id' => null,
                'first_name' => 'Carlo',
                'middle_name' => 'Mendoza',
                'last_name' => 'Bautista',
                'sex' => Gender::Male,
                'birthdate' => '1993-03-11',
                'salary' => 26000.00,
                'address' => 'Poblacion, Makati City',
            ],
            [
                'entity_code' => 'PETC',
                'employee_number' => 'DEMO-PETC-001',
                'email' => 'demo.petc@km100group.ph',
                'user_id' => null,
                'first_name' => 'Patricia',
                'middle_name' => 'Lim',
                'last_name' => 'Gonzales',
                'sex' => Gender::Female,
                'birthdate' => '1996-11-04',
                'salary' => 25000.00,
                'address' => 'Halang, Calamba, Laguna',
            ],
            [
                'entity_code' => 'STC',
                'employee_number' => 'DEMO-STC-002',
                'email' => 'demo.stc2@km100group.ph',
                'user_id' => null,
                'first_name' => 'Rafael',
                'middle_name' => 'Tan',
                'last_name' => 'Diaz',
                'sex' => Gender::Male,
                'birthdate' => '1995-02-18',
                'salary' => 27000.00,
                'address' => 'Cubao, Quezon City',
            ],
            [
                'entity_code' => 'REDGOOSE',
                'employee_number' => 'DEMO-RG-002',
                'email' => 'demo.redgoose2@km100group.ph',
                'user_id' => null,
                'first_name' => 'Bianca',
                'middle_name' => 'Lopez',
                'last_name' => 'Soriano',
                'sex' => Gender::Female,
                'birthdate' => '1997-07-09',
                'salary' => 24000.00,
                'address' => 'BGC, Taguig City',
            ],
        ];

        $idCardService = app(EmployeeIdCardService::class);
        $demoEmployees = [];

        foreach ($demoProfiles as $idx => $profile) {
            $entity = $entities->get($profile['entity_code']);
            if (! $entity) {
                continue;
            }

            $department = Department::withoutEntityScope()
                ->where('entity_id', $entity->id)
                ->first();

            $position = Position::withoutEntityScope()
                ->where('entity_id', $entity->id)
                ->when($department, fn ($q) => $q->where('department_id', $department->id))
                ->first()
                ?? Position::withoutEntityScope()->where('entity_id', $entity->id)->first();

            $schedule = WorkSchedule::withoutGlobalScopes()
                ->where('entity_id', $entity->id)
                ->first();

            $employee = Employee::withoutGlobalScopes()->updateOrCreate(
                ['employee_number' => $profile['employee_number']],
                [
                    'user_id' => $profile['user_id'],
                    'entity_id' => $entity->id,
                    'first_name' => $profile['first_name'],
                    'middle_name' => $profile['middle_name'],
                    'last_name' => $profile['last_name'],
                    'birthdate' => $profile['birthdate'],
                    'sex' => $profile['sex'],
                    'civil_status' => CivilStatus::Single,
                    'email' => $profile['email'],
                    'contact_number' => '+63 917 555 0100',
                    'residential_address' => $profile['address'],
                    'permanent_address' => $profile['address'],
                    'department_id' => $department?->id,
                    'position_id' => $position?->id,
                    'work_schedule_id' => $schedule?->id,
                    'employment_status' => EmploymentStatus::Regular,
                    'date_hired' => '2024-01-15',
                    'regularization_date' => '2024-07-15',
                    'basic_salary' => $profile['salary'],
                ]
            );

            $demoEmployees[] = $employee;

            $dailyRate = round(($profile['salary'] * 12) / 261, 2);
            $hourlyRate = round($dailyRate / 8, 2);

            SalaryStructure::updateOrCreate(
                ['employee_id' => $employee->id],
                [
                    'basic_salary' => $profile['salary'],
                    'pay_frequency' => 'semi-monthly',
                    'payment_method' => 'bank_transfer',
                    'bank_name' => 'BDO',
                    'bank_account_number' => '001234567890',
                    'is_minimum_wage_earner' => false,
                    'daily_rate' => $dailyRate,
                    'hourly_rate' => $hourlyRate,
                    'effective_date' => '2026-01-01',
                    'is_active' => true,
                ]
            );

            SalaryAllowance::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'name' => 'Transportation Allowance',
                ],
                [
                    'amount' => 1500.00,
                    'frequency' => 'per_cutoff',
                    'is_taxable' => false,
                    'is_active' => true,
                ]
            );

            if ($issuer && $employee->idIssuances()->doesntExist()) {
                $idCardService->ensureIssuance(
                    employee: $employee,
                    issuer: $issuer,
                    notes: 'Presentation demo ID card'
                );
            }

            // Seed DTRs across the last 7 days with natural daily variation (ending with 3 Present, 2 Absent, 1 Tardy/Late today)
            // Matrix per dayOffset (6..0) => [presentCount, lateCount] (remaining of 6 are absent)
            $dailyMix = [
                6 => [4, 1], // 4 present, 1 late, 1 absent
                5 => [5, 1], // 5 present, 1 late, 0 absent
                4 => [3, 2], // 3 present, 2 late, 1 absent
                3 => [4, 0], // 4 present, 0 late, 2 absent
                2 => [2, 1], // 2 present, 1 late, 3 absent
                1 => [4, 1], // 4 present, 1 late, 1 absent
                0 => [3, 1], // 3 present, 1 late, 2 absent (today)
            ];

            for ($dayOffset = 6; $dayOffset >= 0; $dayOffset--) {
                $date = now()->subDays($dayOffset)->toDateString();
                [$presentCount, $lateCount] = $dailyMix[$dayOffset];

                if ($idx < $presentCount) {
                    $attributes = [
                        'entity_id' => $employee->entity_id,
                        'time_in' => Carbon::parse("{$date} 07:55:00"),
                        'time_out' => Carbon::parse("{$date} 17:02:00"),
                        'regular_hours' => 8.0,
                        'late_minutes' => 0,
                        'undertime_minutes' => 0,
                        'overtime_hours' => 0,
                        'status' => AttendanceStatus::Present->value,
                        'source' => 'qr_kiosk',
                        'remarks' => 'Presentation demo present log',
                    ];
                } elseif ($idx < ($presentCount + $lateCount)) {
                    $attributes = [
                        'entity_id' => $employee->entity_id,
                        'time_in' => Carbon::parse("{$date} 08:25:00"),
                        'time_out' => Carbon::parse("{$date} 17:00:00"),
                        'regular_hours' => 7.58,
                        'late_minutes' => 25,
                        'undertime_minutes' => 0,
                        'overtime_hours' => 0,
                        'status' => AttendanceStatus::Late->value,
                        'source' => 'qr_kiosk',
                        'remarks' => 'Presentation demo tardy/late log',
                    ];
                } else {
                    $attributes = [
                        'entity_id' => $employee->entity_id,
                        'time_in' => null,
                        'time_out' => null,
                        'regular_hours' => 0,
                        'late_minutes' => 0,
                        'undertime_minutes' => 0,
                        'overtime_hours' => 0,
                        'status' => AttendanceStatus::Absent->value,
                        'source' => 'system',
                        'remarks' => 'Presentation demo absent log',
                    ];
                }

                $existingDtr = DailyTimeRecord::withoutGlobalScopes()
                    ->where('employee_id', $employee->id)
                    ->whereDate('record_date', $date)
                    ->first();

                if ($existingDtr) {
                    $existingDtr->update($attributes);
                } else {
                    DailyTimeRecord::withoutGlobalScopes()->create([
                        'employee_id' => $employee->id,
                        'record_date' => $date,
                        ...$attributes,
                    ]);
                }
            }
        }

        // Seed Leave Credits & sample Leave Requests for the primary demo employee
        $primaryEmployee = $demoEmployees[0] ?? null;
        $vl = LeaveType::withoutEntityScope()->where('code', 'VL')->first();
        $sl = LeaveType::withoutEntityScope()->where('code', 'SL')->first();

        if ($primaryEmployee && $vl) {
            foreach ([(int) now()->year, (int) now()->year + 1] as $yr) {
                LeaveCredit::withoutGlobalScopes()->firstOrCreate(
                    [
                        'employee_id' => $primaryEmployee->id,
                        'leave_type_id' => $vl->id,
                        'year' => $yr,
                    ],
                    [
                        'allocated_days' => 15,
                        'used_days' => 1,
                        'pending_days' => 0,
                        'remaining_days' => 14,
                    ]
                );
            }

            LeaveRequest::withoutGlobalScopes()->firstOrCreate(
                [
                    'employee_id' => $primaryEmployee->id,
                    'leave_type_id' => $vl->id,
                    'reason' => 'Family errand (Demo Upcoming Approved Leave)',
                ],
                [
                    'start_date' => now()->addDays(2)->toDateString(),
                    'end_date' => now()->addDays(3)->toDateString(),
                    'number_of_days' => 2,
                    'status' => RequestStatus::Approved,
                ]
            );
        }

        if ($primaryEmployee && $sl) {
            foreach ([(int) now()->year, (int) now()->year + 1] as $yr) {
                LeaveCredit::withoutGlobalScopes()->firstOrCreate(
                    [
                        'employee_id' => $primaryEmployee->id,
                        'leave_type_id' => $sl->id,
                        'year' => $yr,
                    ],
                    [
                        'allocated_days' => 15,
                        'used_days' => 0,
                        'pending_days' => 1,
                        'remaining_days' => 14,
                    ]
                );
            }

            LeaveRequest::withoutGlobalScopes()->firstOrCreate(
                [
                    'employee_id' => $primaryEmployee->id,
                    'leave_type_id' => $sl->id,
                    'reason' => 'Medical check-up (Demo Pending Leave)',
                ],
                [
                    'start_date' => '2026-12-29',
                    'end_date' => '2026-12-29',
                    'number_of_days' => 1,
                    'status' => RequestStatus::Pending,
                ]
            );
        }

        // Seed 1 computed Payroll Run per entity for December 1-15, 2026 if none exists
        $computationService = app(PayrollComputationService::class);
        foreach ($entities as $entity) {
            if (PayrollRun::withoutGlobalScopes()->where('entity_id', $entity->id)->exists()) {
                continue;
            }

            $run = PayrollRun::withoutGlobalScopes()->create([
                'entity_id' => $entity->id,
                'name' => "December 1-15, 2026 Regular Cutoff - {$entity->short_name}",
                'cutoff_start' => '2026-12-01',
                'cutoff_end' => '2026-12-15',
                'payout_date' => '2026-12-20',
                'period_type' => 'first_half',
                'year' => 2026,
                'month' => 12,
                'status' => 'approved',
                'notes' => 'Presentation demo payroll run.',
            ]);

            $computationService->computePayrollRun($run);
        }

        // Seed 1 group-wide Announcement
        Announcement::withoutGlobalScopes()->firstOrCreate(
            ['title' => 'Welcome to the KM100 Group Multi-Company HRIS'],
            [
                'entity_id' => null,
                'content' => 'All four operating companies (STC, Knoah Mari, Red Goose, and PETC) are now live on one centralized HRIS platform. Employees may view their Digital ID, DTR logs, leave balances, and payslips via the Employee Portal.',
                'is_pinned' => true,
                'published_at' => now()->subDay(),
            ]
        );

        // Clear Dashboard chart cache so the updated 7-day trend appears immediately
        Cache::forget('hris.widget.attendance_chart.all');
        foreach ($entities as $entity) {
            Cache::forget('hris.widget.attendance_chart.'.$entity->code);
        }
    }
}
