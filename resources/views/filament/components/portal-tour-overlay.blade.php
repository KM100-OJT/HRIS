@php
    $canUsePortalTour = auth()->check();

    $nav = fn (string $path): string => '.fi-sidebar-nav a[href$="'.$path.'"]';
    $brand = '.fi-topbar a[href$="/portal"], .fi-sidebar-header';

    $portalTourSteps = [
        [
            'number' => 1,
            'title' => 'Employee Self-Service Portal',
            'path' => '/portal',
            'url' => url('/portal'),
            'points' => [
                [
                    'text' => 'Welcome to the Employee Self-Service Portal—each employee gets their own private view of their records, attendance, and pay.',
                    'targets' => [$brand],
                ],
                [
                    'text' => 'The Dashboard shows your Welcome card, Live Leave Balances, Recent DTR logs, and Company Announcements.',
                    'targets' => ['.fi-wi-stats-overview', '.fi-ta-ctn', '.fi-page-content'],
                ],
                [
                    'text' => 'This eliminates manual follow-ups with HR for payslip copies, attendance checks, or leave balances.',
                    'targets' => ['.fi-user-menu'],
                ],
            ],
        ],
        [
            'number' => 2,
            'title' => 'My Digital QR ID & 201 Profile',
            'path' => '/portal/my-digital-id',
            'url' => url('/portal/my-digital-id'),
            'points' => [
                [
                    'text' => 'My Digital ID displays the employee\'s scannable QR Attendance Badge for the HR Attendance & QR Scan kiosk or PDF download.',
                    'targets' => [$nav('/portal/my-digital-id'), '.fi-page-content'],
                ],
                [
                    'text' => 'My Profile lets employees review their 201 personal details, employment info, and uploaded documents.',
                    'targets' => [$nav('/portal/my-profile')],
                ],
            ],
        ],
        [
            'number' => 3,
            'title' => 'My DTR, Leave & Overtime Requests',
            'path' => '/portal/my-daily-time-records',
            'url' => url('/portal/my-daily-time-records'),
            'points' => [
                [
                    'text' => 'My Daily Time Records shows every Time-In, Time-Out, late minutes, and overtime hours synced from QR scans.',
                    'targets' => [$nav('/portal/my-daily-time-records'), '.fi-ta-ctn'],
                ],
                [
                    'text' => 'Employees can file and track My Leave Requests (with live leave credit validation) and My Overtime Requests directly here.',
                    'targets' => [$nav('/portal/my-leave-requests'), $nav('/portal/my-overtime-requests')],
                ],
            ],
        ],
        [
            'number' => 4,
            'title' => 'My Payslips',
            'path' => '/portal/my-payslips',
            'url' => url('/portal/my-payslips'),
            'points' => [
                [
                    'text' => 'My Payslips lists every approved payroll cutoff with gross pay, statutory deductions, loan deductions, and net pay.',
                    'targets' => [$nav('/portal/my-payslips'), '.fi-page-content'],
                ],
                [
                    'text' => 'Employees can view or download their official Payslip PDFs anytime without asking HR.',
                    'targets' => ['.fi-page-content'],
                ],
            ],
        ],
        [
            'number' => 5,
            'title' => 'My Performance & Announcements',
            'path' => '/portal/my-performance',
            'url' => url('/portal/my-performance'),
            'points' => [
                [
                    'text' => 'My Performance shows completed KPI evaluation scores, rankings, and attended Training Programs.',
                    'targets' => [$nav('/portal/my-performance'), '.fi-page-content'],
                ],
                [
                    'text' => 'Company Announcements keeps everyone updated on HR memos and entity-wide notices—completing the Employee Portal tour.',
                    'targets' => [$nav('/portal/company-announcements')],
                ],
            ],
        ],
    ];
@endphp

@if ($canUsePortalTour)
    @include('filament.components.partials.tour-overlay-shell', [
        'tourId' => 'km100-portal-tour',
        'startEvent' => 'km100-start-portal-tour',
        'storagePrefix' => 'km100_portal_tour',
        'autoStartPath' => '/portal',
        'ariaLabel' => 'Interactive Employee Portal Tour',
        'tourSteps' => $portalTourSteps,
    ])
@endif
