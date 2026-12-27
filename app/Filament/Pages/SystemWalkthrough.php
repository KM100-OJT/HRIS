<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\RestrictsToHrAndSuperAdmin;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class SystemWalkthrough extends Page
{
    use RestrictsToHrAndSuperAdmin;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'System & Compliance';

    protected static ?string $navigationLabel = 'System Walkthrough';

    protected static ?int $navigationSort = 6;

    protected static ?string $title = 'System Presentation Walkthrough';

    protected string $view = 'filament.pages.system-walkthrough';

    /**
     * @return array<int, array{
     *     number: int,
     *     title: string,
     *     duration: string,
     *     screenLabel: string,
     *     script: string,
     *     cues: array<int, string>,
     *     links: array<int, array{label: string, url: string}>
     * }>
     */
    public function getSteps(): array
    {
        return [
            [
                'number' => 1,
                'title' => 'Opening & Multi-Company Overview',
                'duration' => '30 sec',
                'screenLabel' => 'Login / System Intro',
                'script' => 'Good morning everyone. Today, we will present our Multi-Company HRIS built for STC, Knoah Mari, Red Goose, and PETC. Instead of managing separate spreadsheets or separate systems matag kompanya, usa na lang ka platform ang gamit sa Owner ug HR para sa employee records, attendance, leave, ug payroll—ug live hosted na ni siya online.',
                'cues' => [
                    'Start on the Login screen or Dashboard.',
                    'Briefly mention the 4 operating entities: STC, Knoah Mari, Red Goose, and PETC.',
                    'Emphasize that it is already live online and centralized.',
                ],
                'links' => [
                    ['label' => 'Open Dashboard', 'url' => url('/admin')],
                ],
            ],
            [
                'number' => 2,
                'title' => 'Unified Login & Role Separation',
                'duration' => '30 sec',
                'screenLabel' => 'Unified Login & Access Control',
                'script' => 'Diri sa login page, we use one unified login. The system automatically detects who is signing in. If Owner or Super Admin ang mo-login, they have full access to all 4 companies and system settings. If HR Admin, they can manage employees, attendance, and payroll, pero dili siya makahilabot sa system settings ug Owner accounts. And if regular Employee, automatic sila i-route sa ilang Employee Self-Service Portal.',
                'cues' => [
                    'Point out the single login URL for all user types.',
                    'Explain the 3 main roles: Owner (full access), HR Admin (operations only), and Employee (self-service portal).',
                ],
                'links' => [
                    ['label' => 'Open Admin Login', 'url' => url('/admin/login')],
                    ['label' => 'Open Employee Portal', 'url' => url('/portal')],
                ],
            ],
            [
                'number' => 3,
                'title' => 'Dashboard & Company Switcher',
                'duration' => '30 sec',
                'screenLabel' => 'Executive Dashboard',
                'script' => 'Pag-sulod nato sa Dashboard, makita dayon nato ang real-time overview—total active employees, attendance today, pending leave requests, ug payroll status. Sa top right, naa ta\'y Company Switcher—if we select All Operating Businesses, makita ang tibuok group; if we pick Red Goose or STC, automatic ma-filter ang tanang data ug theme color para ana lang nga company.',
                'cues' => [
                    'Show the top-right Company Switcher dropdown.',
                    'Switch between "All Operating Businesses" and "Red Goose" to show the automatic theme & data filter.',
                ],
                'links' => [
                    ['label' => 'Open Dashboard', 'url' => url('/admin')],
                ],
            ],
            [
                'number' => 4,
                'title' => 'Core HR, 201 Files & Issued IDs',
                'duration' => '1 min',
                'screenLabel' => 'Employees & Issued IDs',
                'script' => 'Under Core HR -> Employees, makita nato ang complete 201 files. When creating or editing an employee, naka-organize na siya into 7 clean tabs—Personal Info, Employment, Government IDs, Contacts, Background, Documents, ug Portal Access—so dili libog gamiton. Diri sad sa Core HR -> Issued IDs, HR can generate official CR80 ID Cards with QR codes. Pwede i-print as PDF, ug kung mawala ang ID or mo-resign ang employee, i-click lang ang Revoke so dili na siya mo-valid pag i-scan.',
                'cues' => [
                    'Open an employee profile to show the 7 horizontal tabs.',
                    'Navigate to Core HR -> Issued IDs and show an active ID card, Print PDF, and Revoke action.',
                ],
                'links' => [
                    ['label' => 'Open Employees', 'url' => url('/admin/employees')],
                    ['label' => 'Open Issued IDs', 'url' => url('/admin/issued-ids')],
                ],
            ],
            [
                'number' => 5,
                'title' => 'Work Schedules & QR Attendance',
                'duration' => '45 sec',
                'screenLabel' => 'Schedules & QR Scanner',
                'script' => 'Next, under Work Schedule on an employee\'s profile, HR can assign a base shift or schedule shifts in advance using the interactive calendar—pwede sad mag-create og custom shift directly. For daily tracking, under Time & Leave -> Attendance, employees simply scan their QR ID using a scanner or webcam. Automatic na ma-compute ang time-in, time-out, late minutes, undertime, ug overtime sa ilang Daily Time Records (DTR).',
                'cues' => [
                    'Show the Work Schedule tab on an employee view page (interactive calendar).',
                    'Open Time & Leave -> Attendance to show the QR scanner and DTR log table.',
                ],
                'links' => [
                    ['label' => 'Open Attendance (QR)', 'url' => url('/admin/attendance')],
                    ['label' => 'Open Employees', 'url' => url('/admin/employees')],
                ],
            ],
            [
                'number' => 6,
                'title' => 'Leave Management & Payroll Runs',
                'duration' => '45 sec',
                'screenLabel' => 'Leave Requests & Payroll',
                'script' => 'For Leave Requests, each leave type has a Paid Leave setting. Kung paid leave, mag-check siya og Leave Credits; kung unpaid leave, automatic siya ma-deduct sa payroll. Then under Payroll & Compensation -> Payroll Runs, HR just selects the cutoff period, and the system automatically computes basic pay, absences, overtime, loans, and statutory deductions—SSS, PhilHealth, Pag-IBIG, ug BIR Withholding Tax—ready for payslip PDF download and bank export.',
                'cues' => [
                    'Open Leave Requests to show approval workflow and Paid/Unpaid leave handling.',
                    'Open Payroll Runs to show cutoff computation, statutory deductions, and payslip PDF export.',
                ],
                'links' => [
                    ['label' => 'Open Leave Requests', 'url' => url('/admin/leave-requests')],
                    ['label' => 'Open Payroll Runs', 'url' => url('/admin/payroll-runs')],
                ],
            ],
            [
                'number' => 7,
                'title' => 'Employee Portal & Closing',
                'duration' => '30 sec',
                'screenLabel' => 'Employee Self-Service Portal',
                'script' => 'Lastly, sa Employee Portal, employees can log in to view their own Digital ID, DTR logs, Leave balances, Payslips, ug Performance ranking—dili na sila magsigeg pangutana sa HR for copies. In summary, this HRIS centralizes four companies into one secure, fast, and easy-to-use system. Mao to ang among system—open na mi for questions. Daghang salamat!',
                'cues' => [
                    'Open the Employee Portal (/portal) to show Digital ID, DTR, Leave, and Payslips.',
                    'Deliver the closing line confidently and invite panel questions.',
                ],
                'links' => [
                    ['label' => 'Open Employee Portal', 'url' => url('/portal')],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    public function getFaqCheatSheet(): array
    {
        return [
            [
                'question' => 'Is employee data separated between STC, Knoah Mari, Red Goose, and PETC?',
                'answer' => 'Yes. Every employee, department, position, attendance log, leave request, and payroll run is scoped to its Entity. The Company Switcher lets Owner/HR view one company at a time or all 4 combined.',
            ],
            [
                'question' => 'What happens if an employee loses their ID card or resigns?',
                'answer' => 'HR clicks "Revoke" in Core HR -> Issued IDs. The QR serial immediately becomes invalid at the Attendance scanner while keeping historical attendance records intact.',
            ],
            [
                'question' => 'How are SSS, PhilHealth, Pag-IBIG, and Withholding Tax calculated?',
                'answer' => 'The payroll engine uses configurable statutory contribution tables stored in the database (seeded for current Philippine rates) and applies them automatically per cutoff.',
            ],
            [
                'question' => 'Can an HR Admin delete the Owner account or change system settings?',
                'answer' => 'No. Role-based access control restricts System Settings, Audit Logs, and Owner user management strictly to the Owner role.',
            ],
        ];
    }
}
