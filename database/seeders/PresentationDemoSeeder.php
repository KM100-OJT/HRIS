<?php

namespace Database\Seeders;

use App\Enums\ApplicantStage;
use App\Enums\AttendanceStatus;
use App\Enums\CivilStatus;
use App\Enums\DocumentType;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\RequestStatus;
use App\Enums\RoleName;
use App\Models\Announcement;
use App\Models\DailyTimeRecord;
use App\Models\Department;
use App\Models\DisciplinaryRecord;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\EmployeeLoan;
use App\Models\Entity;
use App\Models\EvaluationPeriod;
use App\Models\JobApplicant;
use App\Models\JobPosting;
use App\Models\LeaveCredit;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\OvertimeRequest;
use App\Models\PayrollRun;
use App\Models\PerformanceEvaluation;
use App\Models\Position;
use App\Models\SalaryAllowance;
use App\Models\SalaryStructure;
use App\Models\TrainingParticipant;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Services\EmployeeIdCardService;
use App\Services\PayrollComputationService;
use App\Services\PerformanceRankingService;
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

        // Seed Expiring Employee Documents (Next 60 Days) for all 6 demo employees
        $expiringDocTypes = [
            ['title' => 'Medical Clearance Certificate', 'type' => DocumentType::MedicalCertificate, 'days' => 12],
            ['title' => 'NBI Clearance Renewal', 'type' => DocumentType::NbiClearance, 'days' => 18],
            ['title' => 'TESDA NC II Competency Certificate', 'type' => DocumentType::TrainingCertificate, 'days' => 25],
            ['title' => 'Fixed-Term Employment Contract', 'type' => DocumentType::EmploymentContract, 'days' => 33],
            ['title' => 'Government ID & Clearance Renewal', 'type' => DocumentType::GovernmentId, 'days' => 42],
            ['title' => 'Annual Physical Exam Clearance', 'type' => DocumentType::MedicalCertificate, 'days' => 51],
        ];

        foreach ($demoEmployees as $docIdx => $docEmp) {
            $docSpec = $expiringDocTypes[$docIdx % count($expiringDocTypes)];
            EmployeeDocument::withoutGlobalScopes()->updateOrCreate(
                [
                    'employee_id' => $docEmp->id,
                    'title' => $docSpec['title'],
                ],
                [
                    'document_type' => $docSpec['type'],
                    'issue_date' => now()->subYear(),
                    'expiry_date' => now()->addDays($docSpec['days']),
                    'remarks' => 'Presentation demo expiring compliance document.',
                ]
            );
        }

        // Seed 5 Employee Loans across demo employees
        $loanSpecs = [
            ['type' => 'SSS Salary Loan', 'ref' => 'DEMO-SSS-001', 'principal' => 20000, 'monthly' => 1000],
            ['type' => 'Pag-IBIG Calamity Loan', 'ref' => 'DEMO-HDMF-002', 'principal' => 15000, 'monthly' => 750],
            ['type' => 'Company Cash Advance', 'ref' => 'DEMO-CA-003', 'principal' => 8000, 'monthly' => 1000],
            ['type' => 'Emergency Medical Loan', 'ref' => 'DEMO-MED-004', 'principal' => 12000, 'monthly' => 1000],
            ['type' => 'Equipment Assistance Loan', 'ref' => 'DEMO-EQ-005', 'principal' => 10000, 'monthly' => 500],
        ];

        foreach ($loanSpecs as $loanIdx => $loanSpec) {
            $loanEmp = $demoEmployees[$loanIdx % count($demoEmployees)] ?? null;
            if (! $loanEmp) {
                continue;
            }

            EmployeeLoan::withoutGlobalScopes()->firstOrCreate(
                ['reference_number' => $loanSpec['ref']],
                [
                    'employee_id' => $loanEmp->id,
                    'loan_type' => $loanSpec['type'],
                    'principal_amount' => $loanSpec['principal'],
                    'term_months' => 12,
                    'monthly_amortization' => $loanSpec['monthly'],
                    'amortization_per_cutoff' => $loanSpec['monthly'] / 2,
                    'balance_remaining' => $loanSpec['principal'] - ($loanSpec['monthly'] * 2),
                    'start_date' => '2026-10-01',
                    'end_date' => '2027-09-30',
                    'status' => 'active',
                    'notes' => 'Presentation demo active loan.',
                ]
            );
        }

        // Seed 5 Leave Requests (3 upcoming approved + 2 pending) & Leave Credits
        $vl = LeaveType::withoutEntityScope()->where('code', 'VL')->first();
        $sl = LeaveType::withoutEntityScope()->where('code', 'SL')->first();

        foreach ($demoEmployees as $lvIdx => $lvEmp) {
            foreach ([$vl, $sl] as $lt) {
                if (! $lt) {
                    continue;
                }
                foreach ([(int) now()->year, (int) now()->year + 1] as $yr) {
                    LeaveCredit::withoutGlobalScopes()->firstOrCreate(
                        [
                            'employee_id' => $lvEmp->id,
                            'leave_type_id' => $lt->id,
                            'year' => $yr,
                        ],
                        [
                            'allocated_days' => 15,
                            'used_days' => $lvIdx < 3 ? 2 : 0,
                            'pending_days' => $lvIdx >= 3 ? 1 : 0,
                            'remaining_days' => $lvIdx < 3 ? 13 : 14,
                        ]
                    );
                }
            }
        }

        $leaveSpecs = [
            ['idx' => 0, 'type' => $vl, 'days' => 2, 'offset' => 2, 'status' => RequestStatus::Approved, 'reason' => 'Family errand (Demo Upcoming Approved Leave)'],
            ['idx' => 1, 'type' => $vl, 'days' => 2, 'offset' => 5, 'status' => RequestStatus::Approved, 'reason' => 'Out-of-town trip (Demo Upcoming Approved Leave)'],
            ['idx' => 2, 'type' => $sl, 'days' => 1, 'offset' => 8, 'status' => RequestStatus::Approved, 'reason' => 'Scheduled dental check-up (Demo Upcoming Approved Leave)'],
            ['idx' => 3, 'type' => $sl, 'days' => 1, 'offset' => 3, 'status' => RequestStatus::Pending, 'reason' => 'Medical check-up (Demo Pending Leave)'],
            ['idx' => 4, 'type' => $vl, 'days' => 2, 'offset' => 12, 'status' => RequestStatus::Pending, 'reason' => 'Personal family matter (Demo Pending Leave)'],
        ];

        foreach ($leaveSpecs as $spec) {
            $emp = $demoEmployees[$spec['idx']] ?? null;
            if (! $emp || ! $spec['type']) {
                continue;
            }

            LeaveRequest::withoutGlobalScopes()->firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'leave_type_id' => $spec['type']->id,
                    'reason' => $spec['reason'],
                ],
                [
                    'start_date' => now()->addDays($spec['offset'])->toDateString(),
                    'end_date' => now()->addDays($spec['offset'] + $spec['days'] - 1)->toDateString(),
                    'number_of_days' => $spec['days'],
                    'status' => $spec['status'],
                ]
            );
        }

        // Seed 5 Overtime Requests (3 Approved + 2 Pending)
        $otSpecs = [
            ['idx' => 0, 'offset' => -4, 'hours' => 2.0, 'status' => RequestStatus::Approved, 'purpose' => 'Month-end payroll & report reconciliation (Demo OT)'],
            ['idx' => 1, 'offset' => -3, 'hours' => 2.5, 'status' => RequestStatus::Approved, 'purpose' => 'Client SLA queue coverage (Demo OT)'],
            ['idx' => 2, 'offset' => -2, 'hours' => 3.0, 'status' => RequestStatus::Approved, 'purpose' => 'Weekend inventory & closing prep (Demo OT)'],
            ['idx' => 3, 'offset' => -1, 'hours' => 2.0, 'status' => RequestStatus::Pending, 'purpose' => 'Emission bay equipment calibration (Demo OT)'],
            ['idx' => 4, 'offset' => 0, 'hours' => 1.5, 'status' => RequestStatus::Pending, 'purpose' => 'TESDA batch encoding support (Demo OT)'],
        ];

        foreach ($otSpecs as $ot) {
            $emp = $demoEmployees[$ot['idx']] ?? null;
            if (! $emp) {
                continue;
            }

            OvertimeRequest::withoutGlobalScopes()->firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'purpose' => $ot['purpose'],
                ],
                [
                    'overtime_date' => now()->addDays($ot['offset'])->toDateString(),
                    'start_time' => '17:00:00',
                    'end_time' => Carbon::parse('17:00:00')->addMinutes((int) ($ot['hours'] * 60))->format('H:i:s'),
                    'hours_requested' => $ot['hours'],
                    'status' => $ot['status'],
                ]
            );
        }

        // Seed at least 5 computed Payroll Runs across entities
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

        $stc = $entities->get('STC');
        if ($stc && PayrollRun::withoutGlobalScopes()->count() < 5) {
            $extraRun = PayrollRun::withoutGlobalScopes()->firstOrCreate(
                [
                    'entity_id' => $stc->id,
                    'name' => 'November 16-30, 2026 Regular Cutoff - STC',
                ],
                [
                    'cutoff_start' => '2026-11-16',
                    'cutoff_end' => '2026-11-30',
                    'payout_date' => '2026-12-05',
                    'period_type' => 'second_half',
                    'year' => 2026,
                    'month' => 11,
                    'status' => 'approved',
                    'notes' => 'Presentation demo prior cutoff run.',
                ]
            );
            $computationService->computePayrollRun($extraRun);
        }

        // Seed 5 Announcements
        $announcements = [
            ['title' => 'Welcome to the KM100 Group Multi-Company HRIS', 'entity_id' => null, 'pinned' => true, 'content' => 'All four operating companies (STC, Knoah Mari, Red Goose, and PETC) are now live on one centralized HRIS platform.'],
            ['title' => '2027 Annual Medical & NBI Clearance Renewal', 'entity_id' => null, 'pinned' => false, 'content' => 'Employees with upcoming document expirations in the next 60 days are reminded to submit updated clearances to HR.'],
            ['title' => 'STC TESDA Accreditation Readiness Briefing', 'entity_id' => $entities->get('STC')?->id, 'pinned' => false, 'content' => 'All instructors and assessors are scheduled for a compliance briefing this Friday at 9:00 AM.'],
            ['title' => 'Red Goose Holiday Peak Shift Schedule', 'entity_id' => $entities->get('REDGOOSE')?->id, 'pinned' => false, 'content' => 'Please check your updated shift assignments under My DTR / Attendance in the Employee Portal.'],
            ['title' => 'Knoah Mari Q4 Performance Evaluation Window', 'entity_id' => $entities->get('KNOAH')?->id, 'pinned' => false, 'content' => 'Supervisors have completed Q4 KPI reviews. View your final ranking in the Employee Portal.'],
        ];

        foreach ($announcements as $ann) {
            Announcement::withoutGlobalScopes()->firstOrCreate(
                ['title' => $ann['title']],
                [
                    'entity_id' => $ann['entity_id'],
                    'content' => $ann['content'],
                    'is_pinned' => $ann['pinned'],
                    'published_at' => now()->subDay(),
                ]
            );
        }

        // Seed 5 Disciplinary Records
        $discSpecs = [
            ['case' => 'DEMO-DISC-001', 'idx' => 0, 'cat' => 'Tardiness & Habitual Absenteeism', 'status' => 'Incident Reported', 'sanction' => null, 'points' => 5],
            ['case' => 'DEMO-DISC-002', 'idx' => 1, 'cat' => 'Failure to Follow SOP', 'status' => 'NTE Issued', 'sanction' => null, 'points' => 10],
            ['case' => 'DEMO-DISC-003', 'idx' => 2, 'cat' => 'Dress Code & ID Compliance', 'status' => 'Sanction Imposed', 'sanction' => 'Verbal Warning', 'points' => 5],
            ['case' => 'DEMO-DISC-004', 'idx' => 3, 'cat' => 'Late Submission of Reports', 'status' => 'Sanction Imposed', 'sanction' => 'Written Warning', 'points' => 10],
            ['case' => 'DEMO-DISC-005', 'idx' => 4, 'cat' => 'Safety Protocol Reminder', 'status' => 'Resolved', 'sanction' => 'Coaching Memo', 'points' => 0],
        ];

        foreach ($discSpecs as $disc) {
            $emp = $demoEmployees[$disc['idx']] ?? null;
            if (! $emp) {
                continue;
            }

            DisciplinaryRecord::withoutEntityScope()->firstOrCreate(
                ['case_number' => $disc['case']],
                [
                    'employee_id' => $emp->id,
                    'entity_id' => $emp->entity_id,
                    'incident_date' => now()->subDays(15),
                    'violation_category' => $disc['cat'],
                    'description' => "Presentation demo disciplinary record for {$disc['cat']}.",
                    'status' => $disc['status'],
                    'sanction' => $disc['sanction'],
                    'penalty_points' => $disc['points'],
                ]
            );
        }

        // Seed 5 Training Programs, Evaluation Period, Evaluations & Top Performers Leaderboard
        $trainingSpecs = [
            ['title' => 'DOLE BOSH Safety Officer Orientation', 'cat' => 'Safety', 'entity_id' => null],
            ['title' => 'TESDA Competency Assessor Workshop', 'cat' => 'Technical', 'entity_id' => $entities->get('STC')?->id],
            ['title' => 'Customer Excellence & Hospitality Standards', 'cat' => 'Service', 'entity_id' => $entities->get('REDGOOSE')?->id],
            ['title' => 'Client SLA & Quality Assurance Mastery', 'cat' => 'Operations', 'entity_id' => $entities->get('KNOAH')?->id],
            ['title' => 'Emission Testing Equipment Calibration & Compliance', 'cat' => 'Technical', 'entity_id' => $entities->get('PETC')?->id],
        ];

        $trainingPrograms = [];
        foreach ($trainingSpecs as $tIdx => $tSpec) {
            $trainingPrograms[] = TrainingProgram::withoutGlobalScopes()->firstOrCreate(
                ['title' => $tSpec['title']],
                [
                    'entity_id' => $tSpec['entity_id'],
                    'provider' => 'KM100 Internal Academy',
                    'category' => $tSpec['cat'],
                    'duration_hours' => 16.0,
                    'trainer_name' => 'HR Training Team',
                    'location' => 'Main Training Room',
                    'start_date' => now()->subDays(30 - ($tIdx * 3))->toDateString(),
                    'end_date' => now()->subDays(28 - ($tIdx * 3))->toDateString(),
                    'description' => "Presentation demo training program: {$tSpec['title']}.",
                ]
            );
        }

        $period = EvaluationPeriod::withoutGlobalScopes()->firstOrCreate(
            ['name' => 'Q4 2026 Group Performance Evaluation'],
            [
                'entity_id' => null,
                'period_type' => 'quarterly',
                'start_date' => '2026-10-01',
                'end_date' => '2026-12-31',
                'status' => 'Active',
                'weight_evaluation' => 50,
                'weight_attendance' => 20,
                'weight_training' => 15,
                'weight_discipline' => 10,
                'weight_commendations' => 5,
            ]
        );

        $evalScores = [96, 94, 91, 89, 88, 86];
        foreach ($demoEmployees as $eIdx => $emp) {
            $tp = $trainingPrograms[$eIdx % count($trainingPrograms)];
            TrainingParticipant::firstOrCreate(
                ['training_program_id' => $tp->id, 'employee_id' => $emp->id],
                [
                    'status' => 'Completed',
                    'certificate_number' => sprintf('DEMO-CERT-2026-%03d', $eIdx + 1),
                    'certificate_issued_at' => now()->subDays(10),
                    'certificate_expiry_date' => now()->addYears(2),
                    'score_rating' => $evalScores[$eIdx] ?? 90,
                ]
            );

            PerformanceEvaluation::withoutGlobalScopes()->firstOrCreate(
                [
                    'evaluation_period_id' => $period->id,
                    'employee_id' => $emp->id,
                    'evaluator_id' => $issuer?->id ?? $portalUser->id,
                ],
                [
                    'evaluator_role' => 'supervisor',
                    'evaluation_type' => 'regular_kpi',
                    'score' => $evalScores[$eIdx] ?? 90,
                    'strengths' => 'Reliable attendance, strong execution, and positive teamwork.',
                    'improvements' => 'Continue cross-training on operational workflows.',
                    'supervisor_comments' => 'Meets and exceeds Q4 KPI targets.',
                    'status' => 'Approved',
                ]
            );
        }

        app(PerformanceRankingService::class)->computePeriodRankings($period);

        // Seed 5 Job Postings & 5 Job Applicants
        $jobSpecs = [
            ['title' => 'Technical Instructor (NC II)', 'code' => 'STC', 'salary' => '₱30,000 — ₱38,000'],
            ['title' => 'Operations Coordinator', 'code' => 'KNOAH', 'salary' => '₱26,000 — ₱32,000'],
            ['title' => 'Front of House Supervisor', 'code' => 'REDGOOSE', 'salary' => '₱28,000 — ₱35,000'],
            ['title' => 'Licensed Emission Technician', 'code' => 'PETC', 'salary' => '₱24,000 — ₱29,000'],
            ['title' => 'HR & Payroll Specialist', 'code' => 'STC', 'salary' => '₱32,000 — ₱40,000'],
        ];

        $postings = [];
        foreach ($jobSpecs as $jSpec) {
            $ent = $entities->get($jSpec['code']) ?? $entities->first();
            $postings[] = JobPosting::withoutGlobalScopes()->firstOrCreate(
                ['title' => $jSpec['title']],
                [
                    'entity_id' => $ent->id,
                    'department_id' => Department::withoutEntityScope()->where('entity_id', $ent->id)->value('id'),
                    'position_id' => Position::withoutEntityScope()->where('entity_id', $ent->id)->value('id'),
                    'employment_type' => 'Full-Time',
                    'openings_count' => 2,
                    'description' => "<p>Full-time opening for {$jSpec['title']}.</p>",
                    'requirements' => '<p>Relevant experience and strong communication skills.</p>',
                    'salary_range' => $jSpec['salary'],
                    'status' => 'Open',
                    'posted_at' => now()->subDays(10),
                    'closing_date' => now()->addDays(20),
                ]
            );
        }

        $applicantSpecs = [
            ['email' => 'demo.applicant1@example.com', 'first' => 'Gabriel', 'last' => 'Navarro', 'stage' => ApplicantStage::Applied],
            ['email' => 'demo.applicant2@example.com', 'first' => 'Clarisse', 'last' => 'Tolentino', 'stage' => ApplicantStage::Screening],
            ['email' => 'demo.applicant3@example.com', 'first' => 'kenneth.dizon@example.com', 'last' => 'Dizon', 'stage' => ApplicantStage::Interview],
            ['email' => 'demo.applicant4@example.com', 'first' => 'Samantha', 'last' => 'Aquino', 'stage' => ApplicantStage::JobOffer],
            ['email' => 'demo.applicant5@example.com', 'first' => 'Jerome', 'last' => 'Pascual', 'stage' => ApplicantStage::Hired],
        ];

        foreach ($applicantSpecs as $aIdx => $aSpec) {
            $posting = $postings[$aIdx % count($postings)];
            JobApplicant::withoutGlobalScopes()->firstOrCreate(
                ['email' => $aSpec['email']],
                [
                    'job_posting_id' => $posting->id,
                    'entity_id' => $posting->entity_id,
                    'first_name' => ucfirst($aSpec['first'] === 'kenneth.dizon@example.com' ? 'Kenneth' : $aSpec['first']),
                    'middle_name' => 'Santos',
                    'last_name' => $aSpec['last'],
                    'contact_number' => '+63 917 555 020'.($aIdx + 1),
                    'stage' => $aSpec['stage'],
                    'rating' => 4,
                    'interview_notes' => 'Presentation demo job applicant.',
                    'expected_salary' => 30000.00,
                ]
            );
        }

        // Clear Dashboard chart & widget caches so all updated widgets appear immediately
        Cache::forget('hris.widget.attendance_chart.all');
        foreach ($entities as $entity) {
            Cache::forget('hris.widget.attendance_chart.'.$entity->code);
        }
    }
}
