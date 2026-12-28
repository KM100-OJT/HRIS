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
            'cue' => 'Start on the Dashboard. Introduce the 4 companies: STC, Knoah Mari, Red Goose, and PETC.',
            'script' => 'Good morning, everyone. Today, I will walk you through my Multi-Company HRIS built for the KM100 Group—covering STC, Knoah Mari, Red Goose, and PETC. Instead of maintaining separate spreadsheets or disconnected tools per company, I built one centralized, live-hosted platform that unifies 201 employee records, QR attendance, leave management, payroll, performance, and recruitment.',
        ],
        [
            'number' => 2,
            'title' => 'Unified Login & Role Separation',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Point to the User Profile menu. Explain Owner, HR Admin, Employee, and Attendance Kiosk roles.',
            'script' => 'Access starts with a single unified login that automatically routes users based on their role. The Owner has full visibility across all four companies plus system-level controls. HR Admins manage day-to-day HR, attendance, and payroll operations, but are restricted from System Settings, Audit Logs, and Owner accounts. Employees are routed straight to their Self-Service Portal, and we also support a dedicated Attendance Kiosk role.',
        ],
        [
            'number' => 3,
            'title' => 'Executive Dashboard & Company Switcher',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '#km100-entity-switcher',
            'cue' => 'Click the Company Switcher dropdown to toggle between All Operating Businesses and a single entity.',
            'script' => 'Here on the Executive Dashboard, you get a real-time operational snapshot—active headcount by entity, a 7-day attendance and tardiness trend chart, upcoming approved leaves, and expiring employee documents. Using the Company Switcher at the top right, I can view All Operating Businesses together or isolate a single company like Red Goose or STC, which instantly filters every module and adapts the brand theme.',
        ],
        [
            'number' => 4,
            'title' => 'Organization: Entities, Departments & Positions',
            'duration' => '25 sec',
            'path' => '/admin/departments',
            'url' => url('/admin/departments'),
            'selector' => 'a[href$="/admin/departments"], .fi-header-heading',
            'cue' => 'Highlight the Organization sidebar group: Entities, Departments, and Positions.',
            'script' => 'Under Organization, I structured Entities, Departments, and Positions. Each of the four companies stores its own corporate profile, logo, TIN, and government employer numbers under Entities, while Departments and Positions are cleanly scoped per company so every employee is mapped accurately.',
        ],
        [
            'number' => 5,
            'title' => 'Core HR: 7-Tab Employee 201 Files',
            'duration' => '35 sec',
            'path' => '/admin/employees',
            'url' => url('/admin/employees'),
            'selector' => 'a[href$="/admin/employees"], .fi-header-heading',
            'cue' => 'Open an employee to show the 7 tabs: Personal, Employment, Gov IDs, Contacts & Background, 201 Files, Movements & Exit, Portal.',
            'script' => 'Moving to Core HR under Employees, this holds the complete digital 201 files with Excel export. To keep data entry clean and organized, I consolidated the employee form into 7 horizontal tabs: Personal, Employment, Gov IDs, Contacts and Background, 201 Files, Movements and Exit, and Portal access—so HR can manage everything from hiring to offboarding in one place.',
        ],
        [
            'number' => 6,
            'title' => 'Core HR: Issued CR80 QR ID Cards',
            'duration' => '30 sec',
            'path' => '/admin/issued-ids',
            'url' => url('/admin/issued-ids'),
            'selector' => 'a[href$="/admin/issued-ids"], .fi-header-heading',
            'cue' => 'Show an active CR80 ID card, Print PDF action, and Revoke action.',
            'script' => 'Next, under Core HR and Issued IDs, HR can issue official CR80 employee ID cards complete with a unique QR serial, photo, and e-signature. Cards can be exported directly as print-ready PDFs. If a card is lost or an employee separates from the company, clicking Revoke immediately invalidates that QR code at the attendance scanner while preserving historical logs.',
        ],
        [
            'number' => 7,
            'title' => 'Core HR: Announcements & Disciplinary Records',
            'duration' => '25 sec',
            'path' => '/admin/announcements',
            'url' => url('/admin/announcements'),
            'selector' => 'a[href$="/admin/announcements"], .fi-header-heading',
            'cue' => 'Mention pinned/company-scoped Announcements and confidential Disciplinary Records.',
            'script' => 'Rounding out Core HR, I included Announcements and Disciplinary Records. HR can broadcast group-wide or entity-specific announcements directly to the Employee Portal, and securely document notices to explain, warnings, or suspensions linked to an employee\'s profile.',
        ],
        [
            'number' => 8,
            'title' => 'Time & Leave: Schedules, Holidays & QR Attendance',
            'duration' => '45 sec',
            'path' => '/admin/attendance',
            'url' => url('/admin/attendance'),
            'selector' => 'a[href$="/admin/attendance"], .fi-header-heading',
            'cue' => 'Show the QR scanner and Daily Time Records (DTR) with computed late, undertime, and overtime.',
            'script' => 'Under Time and Leave, the system handles Work Schedules, Philippine Holidays, and QR Attendance. HR can assign default shifts or schedule custom shifts in advance using the interactive calendar on each employee profile. Here in Attendance, employees scan their QR ID via barcode scanner or webcam, and the engine automatically computes time-in, time-out, late minutes, undertime, and overtime in their Daily Time Records.',
        ],
        [
            'number' => 9,
            'title' => 'Time & Leave: Leave Requests, Credits & Overtime',
            'duration' => '30 sec',
            'path' => '/admin/leave-requests',
            'url' => url('/admin/leave-requests'),
            'selector' => 'a[href$="/admin/leave-requests"], .fi-header-heading',
            'cue' => 'Explain Paid vs Unpaid Leave handling, Leave Credits validation, and Overtime Requests.',
            'script' => 'For Leave Requests, Leave Credits, and Overtime Requests, each leave type is configured as either Paid or Unpaid. When an employee files a paid leave, the system validates their remaining Leave Credits before approval; unpaid leaves are automatically factored as deductions in payroll, while approved overtime requests feed directly into overtime pay.',
        ],
        [
            'number' => 10,
            'title' => 'Payroll & Compensation: Runs, Loans & 13th Month',
            'duration' => '45 sec',
            'path' => '/admin/payroll-runs',
            'url' => url('/admin/payroll-runs'),
            'selector' => 'a[href$="/admin/payroll-runs"], .fi-header-heading',
            'cue' => 'Open a Payroll Run to show statutory deductions (SSS, PhilHealth, Pag-IBIG, BIR), Loans, Payslip PDF, and 13th Month Pay.',
            'script' => 'Under Payroll and Compensation, HR selects a cutoff period to run payroll. The computation engine automatically calculates basic pay, tardiness and absence deductions, overtime, active Employee Loans, and Philippine statutory contributions—SSS, PhilHealth, Pag-IBIG, and BIR Withholding Tax—using configurable rate tables. From here, HR can download individual PDF payslips, export bank payroll files, and generate 13th Month Pay.',
        ],
        [
            'number' => 11,
            'title' => 'Performance & Training: Evaluations & Programs',
            'duration' => '25 sec',
            'path' => '/admin/performance-evaluations',
            'url' => url('/admin/performance-evaluations'),
            'selector' => 'a[href$="/admin/performance-evaluations"], .fi-header-heading',
            'cue' => 'Highlight Performance Evaluations, Evaluation Periods, Rankings, and Training Programs.',
            'script' => 'Under Performance and Training, I built Evaluation Periods, Performance Evaluations, Employee Rankings, and Training Programs. Managers and HR can score employees against structured criteria per period, review rankings across teams, and track training attendance and completion.',
        ],
        [
            'number' => 12,
            'title' => 'Recruitment: Job Postings & Applicants',
            'duration' => '25 sec',
            'path' => '/admin/job-postings',
            'url' => url('/admin/job-postings'),
            'selector' => 'a[href$="/admin/job-postings"], .fi-header-heading',
            'cue' => 'Show Job Postings per entity and Job Applicants pipeline.',
            'script' => 'Under Recruitment, HR can open Job Postings per company and track Job Applicants through each hiring stage—keeping recruitment, onboarding, and 201 record creation connected in one workflow.',
        ],
        [
            'number' => 13,
            'title' => 'System & Compliance: Reports, Audit Logs & Settings',
            'duration' => '30 sec',
            'path' => '/admin/reports-center',
            'url' => url('/admin/reports-center'),
            'selector' => 'a[href$="/admin/reports-center"], .fi-header-heading',
            'cue' => 'Show the 4 Reports Center exports and mention Owner-only Activity Logs, Users/Roles, and System Settings.',
            'script' => 'Under System and Compliance, the Reports Center generates ready-to-submit Headcount, Attendance, Statutory Remittance, and Leave Utilization reports in Excel or PDF. For governance and security, Activity Audit Logs, User and Role permissions, and System Settings are strictly locked to the Owner role.',
        ],
        [
            'number' => 14,
            'title' => 'Employee Self-Service Portal & Closing',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Open User Menu -> Employee Portal (or /portal) to show Digital ID, DTR, Leave, Payslips, and Rankings.',
            'script' => 'Finally, in the Employee Self-Service Portal, employees can log in anytime to view their Digital QR ID, daily attendance logs, leave balances, payslips, performance rankings, and company announcements—eliminating manual follow-ups with HR. That completes the tour of my Multi-Company HRIS. Thank you for your time, and I am now ready for your questions.',
        ],
    ];
@endphp

@if ($canUseTour)
    <div
        id="km100-system-tour"
        x-data="{
            open: false,
            positioned: false,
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
                        this.positioned = false;
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(), 80)));
                    } else if (!hasSeen && window.location.pathname === '/admin') {
                        this.stepIndex = 0;
                        this.open = true;
                        this.positioned = false;
                        localStorage.setItem('km100_tour_active', '1');
                        localStorage.setItem('km100_tour_step', '0');
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(), 120)));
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
                    this.positioned = false;
                    window.location.assign(target.url);
                    return;
                }

                this.open = true;
                this.positioned = false;
                this.$nextTick(() => requestAnimationFrame(() => this.position()));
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
                    this.positioned = false;
                    window.location.assign(target.url);
                    return;
                }

                this.$nextTick(() => requestAnimationFrame(() => this.position()));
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
                this.positioned = false;
                setTimeout(() => { this.open = false; }, 160);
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

                let el = null;
                if (step.selector) {
                    const candidates = Array.from(document.querySelectorAll(step.selector));
                    el = candidates.find((node) => {
                        const r = node.getBoundingClientRect();
                        return r.width > 0 && r.height > 0;
                    }) || null;
                }

                const vw = window.innerWidth;
                const vh = window.innerHeight;
                const cardEl = this.$refs.card;
                const cardW = Math.min(430, vw - 24);
                const cardH = cardEl ? Math.min(cardEl.offsetHeight || 380, vh - 24) : 380;

                if (el) {
                    const rect = el.getBoundingClientRect();
                    const isHuge = rect.height > vh * 0.72 && rect.width > vw * 0.55;

                    if (!isHuge) {
                        const pad = 6;
                        this.spotlightRect = {
                            top: Math.max(4, rect.top - pad),
                            left: Math.max(4, rect.left - pad),
                            width: Math.min(vw - 8, rect.width + pad * 2),
                            height: Math.min(vh - 8, rect.height + pad * 2),
                        };

                        // If target is on the left sidebar, place popover cleanly to its right
                        if (rect.left < vw * 0.3 && rect.right + 18 + cardW <= vw - 12) {
                            const top = Math.max(16, Math.min(rect.top - 16, vh - cardH - 16));
                            const left = rect.right + 18;
                            this.popoverStyle = `top: ${top}px; left: ${left}px; width: ${cardW}px;`;
                            this.positioned = true;
                            return;
                        }

                        let top = rect.bottom + 14;
                        if (top + cardH > vh - 16) {
                            const above = rect.top - cardH - 14;
                            top = above >= 16 ? above : Math.max(16, vh - cardH - 16);
                        }
                        const left = Math.max(12, Math.min(rect.left, vw - cardW - 12));
                        this.popoverStyle = `top: ${top}px; left: ${left}px; width: ${cardW}px;`;
                        this.positioned = true;
                        return;
                    }
                }

                this.spotlightRect = null;
                this.popoverStyle = `bottom: 20px; right: 20px; width: ${cardW}px;`;
                this.positioned = true;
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
            class="pointer-events-none fixed rounded-xl ring-2 ring-white transition-all duration-300 ease-out"
            :class="positioned ? 'opacity-100' : 'opacity-0'"
            :style="spotlightRect
                ? `top:${spotlightRect.top}px;left:${spotlightRect.left}px;width:${spotlightRect.width}px;height:${spotlightRect.height}px;box-shadow:0 0 0 4px rgba(59,130,246,0.75), 0 0 0 9999px rgba(15,23,42,0.62);`
                : ''"
        ></div>

        {{-- Floating Tour Popover Card --}}
        <div
            x-ref="card"
            class="fixed z-10 flex max-h-[calc(100vh-24px)] flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-2xl transition-all duration-300 ease-out dark:border-white/15 dark:bg-gray-900"
            :class="positioned ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-2 scale-95 pointer-events-none'"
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
