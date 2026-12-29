@php
    $user = auth()->user();
    $canUseTour = $user instanceof \App\Models\User
        && $user->hasAnyRole([\App\Enums\RoleName::Owner->value, \App\Enums\RoleName::HrAdmin->value]);

    // Sidebar link helper (scoped to the sidebar so page breadcrumbs never match).
    $nav = fn (string $path): string => '.fi-sidebar-nav a[href$="'.$path.'"]';

    // Dashboard widget helper: finds a widget/section by its visible heading text.
    $widget = fn (string $text): array => ['text' => $text, 'closest' => '.fi-section, .fi-wi-widget'];

    $brand = '.fi-topbar a[href$="/admin"], .fi-sidebar-header';

    $tourSteps = [
        [
            'number' => 1,
            'title' => 'Executive Dashboard & Multi-Company Overview',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'points' => [
                [
                    'text' => 'I built one centralized, live-hosted HRIS for the KM100 Group: STC, Knoah Mari, Red Goose, and PETC.',
                    'targets' => [$brand, $widget('Headcount & Structure')],
                ],
                [
                    'text' => 'The Dashboard gives a real-time overview: 4 live KPI cards, Headcount by Entity, and Expiring Documents (Next 60 Days).',
                    'targets' => ['.fi-wi-stats-overview', $widget('Headcount & Structure'), $widget('Expiring Employee Documents')],
                ],
                [
                    'text' => 'Below are Attendance & Tardiness Trends, Monthly Payroll & Labor Cost Charts, Upcoming Leaves, and the Top Performers Leaderboard.',
                    'targets' => [
                        $widget('Attendance & Tardiness Trend'),
                        $widget('Monthly Payroll & Labor Cost'),
                        $widget('Upcoming Employee Leaves'),
                        $widget('Top Performers Leaderboard'),
                    ],
                ],
            ],
        ],
        [
            'number' => 2,
            'title' => 'Unified Login, Roles & Company Switcher',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'points' => [
                [
                    'text' => 'One unified login routes users by role (see the User Menu): Owner (full access), HR Admin (operations only), Employee (/portal), and Attendance Kiosk.',
                    'targets' => ['.fi-user-menu'],
                ],
                [
                    'text' => 'This Company Switcher toggles between All Operating Businesses and any single entity.',
                    'targets' => ['#km100-entity-switcher'],
                ],
                [
                    'text' => 'Picking Red Goose or STC instantly scopes all tables, KPIs, charts, and the brand theme to that company.',
                    'targets' => ['#km100-entity-switcher', $brand, '.fi-wi-stats-overview'],
                ],
            ],
        ],
        [
            'number' => 3,
            'title' => 'Core HR (Employees, Issued IDs, Announcements, Discipline)',
            'duration' => '45 sec',
            'path' => '/admin/employees',
            'url' => url('/admin/employees'),
            'points' => [
                [
                    'text' => 'Employees: complete 201 files in 7 tabs (Personal, Employment, Gov IDs AES-256 encrypted, Contacts & Background, 201 Files, Movements & Exit, Portal) + Excel export.',
                    'targets' => [$nav('/admin/employees'), ['text' => 'Export to Excel', 'closest' => 'button, a']],
                ],
                [
                    'text' => 'Issued IDs: generates CR80 QR ID cards with Print PDF and instant Revoke for lost or resigned cards.',
                    'targets' => [$nav('/admin/issued-ids')],
                ],
                [
                    'text' => 'Announcements & Disciplinary Records: broadcast company or group updates to /portal and log confidential NTEs and warnings.',
                    'targets' => [$nav('/admin/announcements'), $nav('/admin/disciplinary-records')],
                ],
            ],
        ],
        [
            'number' => 4,
            'title' => 'Organization (Entities, Departments, Positions)',
            'duration' => '25 sec',
            'path' => '/admin/entities',
            'url' => url('/admin/entities'),
            'points' => [
                [
                    'text' => 'Organization includes Entities, Departments, and Positions.',
                    'targets' => [$nav('/admin/entities'), $nav('/admin/departments'), $nav('/admin/positions')],
                ],
                [
                    'text' => 'Entities (shown here) store each company\'s logo, corporate profile, TIN, and government employer numbers.',
                    'targets' => [$nav('/admin/entities'), '.fi-ta-ctn'],
                ],
                [
                    'text' => 'Departments and Positions are scoped per company so every employee is assigned cleanly.',
                    'targets' => [$nav('/admin/departments'), $nav('/admin/positions')],
                ],
            ],
        ],
        [
            'number' => 5,
            'title' => 'Time & Leave (Attendance, Leaves, Credits, Overtime)',
            'duration' => '45 sec',
            'path' => '/admin/attendance',
            'url' => url('/admin/attendance'),
            'points' => [
                [
                    'text' => 'QR Attendance: employees scan via USB scanner or webcam; 1st scan = Time-In, 2nd scan (after 60s) = Time-Out, auto-computing late, undertime, and OT.',
                    'targets' => [
                        $nav('/admin/attendance'),
                        ['text' => 'QR Attendance Scanner Station', 'closest' => '.rounded-2xl'],
                        ['text' => 'QR Camera Scanner', 'closest' => '.rounded-2xl'],
                    ],
                ],
                [
                    'text' => 'The Attendance Log below lists every scan with Time In, Time Out, Late, Hours, and Status; Work Schedules and Holidays drive the computation.',
                    'targets' => [
                        ['text' => 'Attendance Log', 'closest' => '.rounded-2xl'],
                        $nav('/admin/work-schedules'),
                        $nav('/admin/holidays'),
                    ],
                ],
                [
                    'text' => 'Leave Requests, Credits & Overtime: paid leaves check Leave Credits, unpaid leaves deduct in payroll, and approved OT flows into pay.',
                    'targets' => [$nav('/admin/leave-requests'), $nav('/admin/leave-credits'), $nav('/admin/overtime-requests')],
                ],
            ],
        ],
        [
            'number' => 6,
            'title' => 'Payroll & Compensation (Runs, Loans, 13th Month)',
            'duration' => '45 sec',
            'path' => '/admin/payroll-runs',
            'url' => url('/admin/payroll-runs'),
            'points' => [
                [
                    'text' => 'Payroll Runs: auto-computes basic pay, absences, late/OT, and Employee Loans per cutoff.',
                    'targets' => [$nav('/admin/payroll-runs'), $nav('/admin/employee-loans'), '.fi-ta-ctn'],
                ],
                [
                    'text' => 'Applies SSS, PhilHealth, Pag-IBIG, and BIR Withholding Tax (TRAIN Law) from configurable statutory tables.',
                    'targets' => ['.fi-ta-ctn'],
                ],
                [
                    'text' => 'Each run supports Payslip PDFs, Export Bank File (CSV) for corporate bank upload, and 13th Month Pay.',
                    'targets' => ['.fi-ta-ctn', $nav('/admin/thirteenth-months')],
                ],
            ],
        ],
        [
            'number' => 7,
            'title' => 'Performance & Training (Evaluations, Rankings, Training)',
            'duration' => '25 sec',
            'path' => '/admin/performance-evaluations',
            'url' => url('/admin/performance-evaluations'),
            'points' => [
                [
                    'text' => 'Performance Evaluations score employees against weighted KPI templates per Evaluation Period.',
                    'targets' => [$nav('/admin/performance-evaluations'), '.fi-ta-ctn'],
                ],
                [
                    'text' => 'Scores combine with attendance, training, and discipline into the 5-factor Group Top Performers Leaderboard on the Dashboard.',
                    'targets' => [$nav('/admin')],
                ],
                [
                    'text' => 'Training Programs track employee certifications and completion scores.',
                    'targets' => [$nav('/admin/training-programs')],
                ],
            ],
        ],
        [
            'number' => 8,
            'title' => 'Recruitment (Job Postings & Job Applicants)',
            'duration' => '25 sec',
            'path' => '/admin/job-postings',
            'url' => url('/admin/job-postings'),
            'points' => [
                [
                    'text' => 'Recruitment handles external hiring through Job Postings and Job Applicants (Applied → Interview → Offer → Hired).',
                    'targets' => [$nav('/admin/job-postings'), $nav('/admin/job-applicants')],
                ],
                [
                    'text' => 'Hired applicants convert directly into new Employee 201 records.',
                    'targets' => [$nav('/admin/job-applicants'), $nav('/admin/employees')],
                ],
                [
                    'text' => 'Existing employees who are promoted or transferred across companies use Movements & Exit on their 201 file instead.',
                    'targets' => [$nav('/admin/employees')],
                ],
            ],
        ],
        [
            'number' => 9,
            'title' => 'System & Compliance (Reports Center & Audit Logs)',
            'duration' => '25 sec',
            'path' => '/admin/reports-center',
            'url' => url('/admin/reports-center'),
            'points' => [
                [
                    'text' => 'Reports Center exports Headcount, Attendance, Statutory Remittance, and Leave Utilization in Excel or PDF.',
                    'targets' => [$nav('/admin/reports-center'), '.fi-page-content'],
                ],
                [
                    'text' => 'Activity Audit Logs, Users, Roles, and System Settings are strictly restricted to the Owner role—completing the Admin HRIS overview.',
                    'targets' => [
                        $nav('/admin/activity-logs'),
                        $nav('/admin/users'),
                        $nav('/admin/roles'),
                        $nav('/admin/system-settings'),
                    ],
                ],
            ],
        ],
    ];
@endphp

@if ($canUseTour)
    @include('filament.components.partials.tour-overlay-shell', [
        'tourId' => 'km100-system-tour',
        'startEvent' => 'km100-start-tour',
        'storagePrefix' => 'km100_tour',
        'autoStartPath' => '/admin',
        'ariaLabel' => 'Interactive System Tour',
        'tourSteps' => $tourSteps,
    ])
@endif
