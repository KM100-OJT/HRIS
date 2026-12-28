@php
    $user = auth()->user();
    $canUseTour = $user instanceof \App\Models\User
        && $user->hasAnyRole([\App\Enums\RoleName::Owner->value, \App\Enums\RoleName::HrAdmin->value]);

    $tourSteps = [
        [
            'number' => 1,
            'title' => 'Opening & Multi-Company Overview',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-sidebar-header',
            'cue' => 'Start here on the Dashboard. Mention the 4 companies: STC, Knoah Mari, Red Goose, and PETC.',
            'script' => 'Good morning, everyone. Today, I will present my Multi-Company HRIS built for STC, Knoah Mari, Red Goose, and PETC. Instead of managing separate spreadsheets or separate systems for each company, the Owner and HR team can now use a single centralized platform for organization structure, 201 files, attendance, leave, payroll, performance, and recruitment—and it is already live online.',
        ],
        [
            'number' => 2,
            'title' => 'Unified Login & Role Separation',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Point to the User Profile menu. Explain Owner (full access), HR Admin (operations), and Employee (portal).',
            'script' => 'On the login page, I implemented one unified login for everyone. The system automatically detects who is signing in. If the Owner or Super Admin logs in, they have full access across all four companies and system settings. If an HR Admin logs in, they can manage HR, attendance, and payroll operations, but they cannot touch system settings or Owner accounts. Regular employees are automatically routed to their Employee Self-Service Portal.',
        ],
        [
            'number' => 3,
            'title' => 'Executive Dashboard & Company Switcher',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '#km100-entity-switcher',
            'cue' => 'Click the Company Switcher dropdown to switch between All Operating Businesses and a specific company.',
            'script' => 'Once inside the Dashboard, you immediately see a real-time overview—active headcount, 7-day attendance trends, upcoming approved leaves, expiring documents, and payroll status. In the top-right corner, I added the Company Switcher. Selecting All Operating Businesses shows the entire group, while choosing Red Goose or STC automatically filters all records and updates the theme color for that company.',
        ],
        [
            'number' => 4,
            'title' => 'Organization: Entities, Departments & Positions',
            'duration' => '30 sec',
            'path' => '/admin/departments',
            'url' => url('/admin/departments'),
            'selector' => '.fi-main',
            'cue' => 'Show the Organization sidebar group: Entities, Departments, and Positions.',
            'script' => 'Under Organization, I structured Entities, Departments, and Positions. Each of the four companies has its own branding, TIN, and government employer numbers under Entities, while Departments and Positions are cleanly scoped per company so every employee is assigned to the right organizational unit.',
        ],
        [
            'number' => 5,
            'title' => 'Core HR: 7-Tab Employee 201 Files',
            'duration' => '35 sec',
            'path' => '/admin/employees',
            'url' => url('/admin/employees'),
            'selector' => '.fi-main',
            'cue' => 'Click Edit or View on an employee to show the 7 horizontal tabs and Excel export.',
            'script' => 'Under Core HR and Employees, I built the complete 201 employee files with Excel export support. When creating or editing an employee, all fields are organized into 7 clean horizontal tabs—Personal Info, Employment, Government IDs, Contacts, Background, Documents, and Portal Access—making it fast and intuitive for HR to maintain.',
        ],
        [
            'number' => 6,
            'title' => 'Core HR: Issued CR80 QR ID Cards',
            'duration' => '30 sec',
            'path' => '/admin/issued-ids',
            'url' => url('/admin/issued-ids'),
            'selector' => '.fi-main',
            'cue' => 'Point to an issued CR80 ID card, Print PDF button, and Revoke action.',
            'script' => 'Here under Core HR and Issued IDs, HR can generate official CR80 ID cards with unique QR codes and e-signatures. Cards can be printed directly as PDF, and if an employee loses their ID or resigns, HR simply clicks Revoke so the QR code immediately becomes invalid when scanned.',
        ],
        [
            'number' => 7,
            'title' => 'Core HR: Announcements & Disciplinary Records',
            'duration' => '25 sec',
            'path' => '/admin/announcements',
            'url' => url('/admin/announcements'),
            'selector' => '.fi-main',
            'cue' => 'Mention Company Announcements (group-wide or per-company) and Disciplinary Records tracking.',
            'script' => 'Also under Core HR, I included Announcements and Disciplinary Records. HR can publish group-wide or company-specific announcements straight to the Employee Portal, and securely log notices to explain, suspensions, or disciplinary actions on an employee\'s record.',
        ],
        [
            'number' => 8,
            'title' => 'Time & Leave: Schedules, Holidays & QR Attendance',
            'duration' => '45 sec',
            'path' => '/admin/attendance',
            'url' => url('/admin/attendance'),
            'selector' => '.fi-main',
            'cue' => 'Show the QR scanner and Daily Time Records (DTR) table with automatic late/undertime/OT.',
            'script' => 'Under Time and Leave, I built Work Schedules, Philippine Holidays, and QR Attendance. HR can assign base shifts or schedule shifts in advance using the interactive calendar. For daily tracking here in Attendance, employees simply scan their QR ID using a scanner or webcam, and the system automatically computes time-in, time-out, late minutes, undertime, and overtime in their Daily Time Records.',
        ],
        [
            'number' => 9,
            'title' => 'Time & Leave: Leave Requests, Credits & Overtime',
            'duration' => '30 sec',
            'path' => '/admin/leave-requests',
            'url' => url('/admin/leave-requests'),
            'selector' => '.fi-main',
            'cue' => 'Highlight Leave Requests approval, Leave Credits, and Overtime Requests.',
            'script' => 'Still under Time and Leave, we have Leave Requests, Leave Credits, and Overtime Requests. Each leave type has a Paid Leave setting—if it is a paid leave, the system checks and deducts from the employee\'s Leave Credits; if unpaid, it is automatically deducted in payroll. Approved overtime requests also flow straight into payroll computation.',
        ],
        [
            'number' => 10,
            'title' => 'Payroll & Compensation: Runs, Loans & 13th Month',
            'duration' => '40 sec',
            'path' => '/admin/payroll-runs',
            'url' => url('/admin/payroll-runs'),
            'selector' => '.fi-main',
            'cue' => 'Show a Payroll Run cutoff, statutory deductions, Employee Loans, and 13th Month Pay.',
            'script' => 'Under Payroll and Compensation, HR selects the cutoff period to generate a Payroll Run. The engine automatically computes basic pay, absences, overtime, active Employee Loans, and Philippine statutory deductions—SSS, PhilHealth, Pag-IBIG, and BIR Withholding Tax—ready for payslip PDF downloads and bank export. It also includes automated 13th Month Pay computation.',
        ],
        [
            'number' => 11,
            'title' => 'Performance & Training: Evaluations & Programs',
            'duration' => '25 sec',
            'path' => '/admin/performance-evaluations',
            'url' => url('/admin/performance-evaluations'),
            'selector' => '.fi-main',
            'cue' => 'Point out Evaluation Periods, Performance Rankings, and Training Programs.',
            'script' => 'Under Performance and Training, I built Performance Evaluations, Evaluation Periods, Rankings, and Training Programs. Supervisors and HR can score employees per evaluation period, view company-wide rankings, and track employee training enrollments and completions.',
        ],
        [
            'number' => 12,
            'title' => 'Recruitment: Job Postings & Applicants',
            'duration' => '25 sec',
            'path' => '/admin/job-postings',
            'url' => url('/admin/job-postings'),
            'selector' => '.fi-main',
            'cue' => 'Show Job Postings and Job Applicants pipeline.',
            'script' => 'Under Recruitment, HR can publish Job Postings per entity and track Job Applicants from application through interview and hiring—keeping the entire hiring pipeline inside the same HRIS.',
        ],
        [
            'number' => 13,
            'title' => 'System & Compliance: Reports, Audit Logs & Settings',
            'duration' => '30 sec',
            'path' => '/admin/reports-center',
            'url' => url('/admin/reports-center'),
            'selector' => '.fi-main',
            'cue' => 'Show Reports Center exports, and mention Owner-only Audit Logs, Users/Roles, and System Settings.',
            'script' => 'Under System and Compliance, HR and the Owner can generate Excel and PDF reports from the Reports Center for attendance, headcount, and statutory remittances. For security, Activity Audit Logs, User and Role management, and System Settings are strictly restricted to the Owner role.',
        ],
        [
            'number' => 14,
            'title' => 'Employee Portal & Closing',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Open User Menu -> Employee Portal (or /portal) to show Digital ID, DTR, Leave, and Payslips, then close.',
            'script' => 'Lastly, in the Employee Self-Service Portal, employees can log in anytime to view their own Digital ID, DTR logs, leave balances, payslips, and performance rankings—reducing repetitive requests to HR. In summary, this HRIS centralizes four companies into one secure, fast, and complete platform. Thank you very much, and I am now open for your questions.',
        ],
    ];
@endphp

@if ($canUseTour)
    <div
        id="km100-system-tour"
        x-data="{
            open: false,
            stepIndex: 0,
            copied: false,
            steps: @js($tourSteps),
            spotlightRect: null,
            popoverStyle: '',
            init() {
                window.addEventListener('km100-start-tour', () => this.start(0));
                window.addEventListener('resize', () => { if (this.open) this.position(); });
                window.addEventListener('scroll', () => { if (this.open) this.position(); }, true);
                window.addEventListener('keydown', (e) => {
                    if (!this.open) return;
                    if (e.key === 'Escape') this.finish();
                    if (e.key === 'ArrowRight') this.next();
                    if (e.key === 'ArrowLeft') this.prev();
                });

                try {
                    const isActive = localStorage.getItem('km100_tour_active') === '1';
                    const hasSeen = localStorage.getItem('km100_tour_seen') === '1';
                    const savedIdx = parseInt(localStorage.getItem('km100_tour_step') || '0', 10);

                    if (isActive && savedIdx >= 0 && savedIdx < this.steps.length) {
                        this.stepIndex = savedIdx;
                        this.open = true;
                        this.$nextTick(() => setTimeout(() => this.position(), 180));
                    } else if (!hasSeen && window.location.pathname === '/admin') {
                        this.stepIndex = 0;
                        this.open = true;
                        localStorage.setItem('km100_tour_active', '1');
                        localStorage.setItem('km100_tour_step', '0');
                        this.$nextTick(() => setTimeout(() => this.position(), 250));
                    }
                } catch (e) {}
            },
            get current() {
                return this.steps[this.stepIndex] || this.steps[0];
            },
            start(idx = 0) {
                this.stepIndex = idx;
                try {
                    localStorage.setItem('km100_tour_active', '1');
                    localStorage.setItem('km100_tour_step', String(idx));
                } catch (e) {}

                const target = this.steps[idx];
                if (target && window.location.pathname !== target.path) {
                    window.location.assign(target.url);
                    return;
                }

                this.open = true;
                this.$nextTick(() => setTimeout(() => this.position(), 120));
            },
            goTo(idx) {
                if (idx < 0 || idx >= this.steps.length) return;
                this.stepIndex = idx;
                this.copied = false;
                try {
                    localStorage.setItem('km100_tour_active', '1');
                    localStorage.setItem('km100_tour_step', String(idx));
                } catch (e) {}

                const target = this.steps[idx];
                if (target && window.location.pathname !== target.path) {
                    window.location.assign(target.url);
                    return;
                }

                this.$nextTick(() => setTimeout(() => this.position(), 100));
            },
            next() {
                if (this.stepIndex >= this.steps.length - 1) {
                    this.finish();
                    return;
                }
                this.goTo(this.stepIndex + 1);
            },
            prev() {
                if (this.stepIndex > 0) {
                    this.goTo(this.stepIndex - 1);
                }
            },
            finish() {
                this.open = false;
                try {
                    localStorage.removeItem('km100_tour_active');
                    localStorage.removeItem('km100_tour_step');
                    localStorage.setItem('km100_tour_seen', '1');
                } catch (e) {}
            },
            copyScript() {
                if (navigator.clipboard && this.current) {
                    navigator.clipboard.writeText(this.current.script);
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 1600);
                }
            },
            position() {
                const step = this.current;
                if (!step) return;

                const el = step.selector ? document.querySelector(step.selector) : null;
                const vw = window.innerWidth;
                const vh = window.innerHeight;
                const cardEl = this.$refs.card;
                const cardW = Math.min(430, vw - 24);
                const cardH = cardEl ? Math.min(cardEl.offsetHeight || 380, vh - 24) : 380;

                if (el) {
                    const rect = el.getBoundingClientRect();
                    const isVisible = rect.width > 0 && rect.height > 0;
                    const isHuge = rect.height > vh * 0.72 && rect.width > vw * 0.55;

                    if (isVisible && !isHuge) {
                        const pad = 6;
                        this.spotlightRect = {
                            top: Math.max(4, rect.top - pad),
                            left: Math.max(4, rect.left - pad),
                            width: Math.min(vw - 8, rect.width + pad * 2),
                            height: Math.min(vh - 8, rect.height + pad * 2),
                        };

                        let top = rect.bottom + 14;
                        if (top + cardH > vh - 16) {
                            const above = rect.top - cardH - 14;
                            top = above >= 16 ? above : Math.max(16, vh - cardH - 16);
                        }
                        const left = Math.max(12, Math.min(rect.left, vw - cardW - 12));
                        this.popoverStyle = `top: ${top}px; left: ${left}px; width: ${cardW}px;`;
                        return;
                    }
                }

                // Fallback or full-page module highlight: anchor cleanly to bottom-right inside viewport
                this.spotlightRect = null;
                this.popoverStyle = `bottom: 20px; right: 20px; width: ${cardW}px;`;
            }
        }"
        x-show="open"
        x-cloak
        class="fixed inset-0 z-[9999]"
        role="dialog"
        aria-modal="true"
        aria-label="Interactive System Tour"
    >
        {{-- Dimmed Backdrop (when no tight spotlight) --}}
        <div
            x-show="!spotlightRect"
            class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px] transition-opacity"
            @click="finish()"
        ></div>

        {{-- Spotlight Cutout Box --}}
        <div
            x-show="spotlightRect"
            class="pointer-events-none fixed rounded-xl ring-2 ring-primary-400 transition-all duration-200"
            :style="spotlightRect
                ? `top:${spotlightRect.top}px;left:${spotlightRect.left}px;width:${spotlightRect.width}px;height:${spotlightRect.height}px;box-shadow:0 0 0 9999px rgba(15,23,42,0.62);`
                : ''"
        ></div>

        {{-- Floating Tour Popover Card --}}
        <div
            x-ref="card"
            class="fixed z-10 flex max-h-[calc(100vh-24px)] flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-2xl transition-all duration-200 dark:border-white/15 dark:bg-gray-900"
            :style="popoverStyle"
        >
            {{-- Top Row --}}
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-md bg-primary-600 px-2 py-0.5 text-xs font-bold tabular-nums text-white"
                          x-text="`Step ${stepIndex + 1} / ${steps.length}`"></span>
                    <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                          x-text="current.duration"></span>
                    <span class="text-[11px] font-semibold text-primary-600 dark:text-primary-400">Presentation Script</span>
                </div>

                <button
                    type="button"
                    @click="finish()"
                    class="km-focus-ring rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                    aria-label="Close tour"
                >
                    <x-filament::icon icon="heroicon-o-x-mark" class="h-4 w-4" />
                </button>
            </div>

            {{-- Title --}}
            <h3 class="mt-2.5 text-base font-bold text-gray-900 dark:text-white" x-text="current.title"></h3>

            {{-- Cue --}}
            <p class="mt-1 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-900 dark:bg-amber-500/10 dark:text-amber-200"
               x-text="current.cue"></p>

            {{-- Spoken Script --}}
            <div class="mt-3 min-h-0 flex-1 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm leading-relaxed text-gray-900 dark:border-white/10 dark:bg-gray-950/70 dark:text-gray-100">
                <span x-text="`&quot;${current.script}&quot;`"></span>
            </div>

            {{-- Progress Dots --}}
            <div class="mt-3 flex items-center justify-center gap-1.5">
                <template x-for="(s, idx) in steps" :key="s.number">
                    <button
                        type="button"
                        @click="goTo(idx)"
                        :aria-label="`Go to step ${idx + 1}`"
                        :class="idx === stepIndex ? 'w-5 bg-primary-600 dark:bg-primary-400' : 'w-1.5 bg-gray-300 hover:bg-gray-400 dark:bg-gray-700'"
                        class="h-1.5 rounded-full transition-all"
                    ></button>
                </template>
            </div>

            {{-- Footer Controls --}}
            <div class="mt-4 flex items-center justify-between gap-2 border-t border-gray-100 pt-3 dark:border-white/10">
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="finish()"
                        class="km-focus-ring text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        End Tour
                    </button>
                    <button
                        type="button"
                        @click="copyScript()"
                        class="km-focus-ring text-xs font-semibold text-primary-600 hover:underline dark:text-primary-400"
                        x-text="copied ? 'Copied!' : 'Copy'"
                    ></button>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="prev()"
                        :disabled="stepIndex === 0"
                        class="km-focus-ring rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-white/10 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                    >
                        ← Back
                    </button>

                    <button
                        type="button"
                        @click="next()"
                        class="km-focus-ring rounded-lg bg-primary-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-primary-500"
                        x-text="stepIndex === steps.length - 1 ? 'Finish ✓' : 'Next →'"
                    ></button>
                </div>
            </div>
        </div>
    </div>
@endif
