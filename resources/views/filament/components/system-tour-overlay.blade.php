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
            'selector' => '.fi-wi-stats-overview, .fi-sidebar-header',
            'cue' => 'Start on the Dashboard and introduce all 4 companies.',
            'points' => [
                'I built a centralized Multi-Company HRIS for the KM100 Group: STC, Knoah Mari, Red Goose, and PETC.',
                'Replaces separate spreadsheets and disconnected tools with one live-hosted platform.',
                'Unifies 201 files, QR attendance, leave, payroll, performance, and recruitment.',
            ],
        ],
        [
            'number' => 2,
            'title' => 'Unified Login & Role Separation',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Point to the User Profile menu and explain role routing.',
            'points' => [
                'One unified login automatically routes each user based on their role:',
                'Owner: full access across all 4 companies, Audit Logs, Users, and System Settings.',
                'HR Admin: manages HR, attendance, and payroll, but cannot touch Settings or Owner accounts.',
                'Employee & Kiosk: routed to Employee Self-Service Portal (/portal) or Attendance Kiosk.',
            ],
        ],
        [
            'number' => 3,
            'title' => 'Executive Dashboard & Company Switcher',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '#km100-entity-switcher',
            'cue' => 'Click the Company Switcher dropdown at the top right.',
            'points' => [
                'Real-time overview: active headcount, 7-day attendance trend, upcoming leaves, and expiring docs.',
                'Company Switcher toggles between All Operating Businesses and a single company.',
                'Selecting Red Goose or STC instantly filters all data and updates the brand theme.',
            ],
        ],
        [
            'number' => 4,
            'title' => 'Organization: Entities, Departments & Positions',
            'duration' => '25 sec',
            'path' => '/admin/departments',
            'url' => url('/admin/departments'),
            'selector' => '.fi-header, a[href$="/admin/departments"]',
            'cue' => 'Point to Entities, Departments, and Positions in the sidebar.',
            'points' => [
                'Entities store each company\'s profile, logo, TIN, and government employer numbers.',
                'Departments and Positions are scoped cleanly per company.',
                'Keeps every employee mapped to the right company and organizational unit.',
            ],
        ],
        [
            'number' => 5,
            'title' => 'Core HR: 7-Tab Employee 201 Files',
            'duration' => '35 sec',
            'path' => '/admin/employees',
            'url' => url('/admin/employees'),
            'selector' => '.fi-ta-header-toolbar, .fi-header',
            'cue' => 'Open an employee record to show the 7 horizontal tabs and Excel export.',
            'points' => [
                'Complete digital 201 files with search, entity filtering, and Excel export.',
                'I consolidated the form into 7 clean tabs: Personal, Employment, Gov IDs, Contacts & Background, 201 Files, Movements & Exit, and Portal.',
                'Covers the full employee lifecycle from hiring to offboarding in one screen.',
            ],
        ],
        [
            'number' => 6,
            'title' => 'Core HR: Issued CR80 QR ID Cards',
            'duration' => '30 sec',
            'path' => '/admin/issued-ids',
            'url' => url('/admin/issued-ids'),
            'selector' => '.fi-ta-ctn, .fi-header',
            'cue' => 'Point to Print PDF and Revoke on an issued ID card.',
            'points' => [
                'Generates official CR80 employee ID cards with unique QR serial, photo, and e-signature.',
                'Print-ready PDF export directly from the table.',
                'Clicking Revoke immediately invalidates lost or resigned employee QR codes at the scanner.',
            ],
        ],
        [
            'number' => 7,
            'title' => 'Core HR: Announcements & Disciplinary Records',
            'duration' => '25 sec',
            'path' => '/admin/announcements',
            'url' => url('/admin/announcements'),
            'selector' => '.fi-header, .fi-ta-ctn',
            'cue' => 'Mention pinned Announcements and Disciplinary Records.',
            'points' => [
                'Announcements broadcast group-wide or company-specific updates to the Employee Portal.',
                'Disciplinary Records securely log notices to explain, warnings, and suspensions.',
            ],
        ],
        [
            'number' => 8,
            'title' => 'Time & Leave: Schedules, Holidays & QR Attendance',
            'duration' => '45 sec',
            'path' => '/admin/attendance',
            'url' => url('/admin/attendance'),
            'selector' => '[x-ref="kioskRoot"] > div:first-child, .fi-header',
            'cue' => 'Show the QR scanner and Daily Time Records (DTR) table.',
            'points' => [
                'Supports Work Schedules (plus interactive calendar scheduling) and Philippine Holidays.',
                'Employees scan their QR ID via barcode scanner or webcam.',
                'Automatically computes time-in, time-out, late minutes, undertime, and overtime in DTR.',
            ],
        ],
        [
            'number' => 9,
            'title' => 'Time & Leave: Leave Requests, Credits & Overtime',
            'duration' => '30 sec',
            'path' => '/admin/leave-requests',
            'url' => url('/admin/leave-requests'),
            'selector' => '.fi-ta-ctn, .fi-header',
            'cue' => 'Highlight Leave approval, Leave Credits, and Overtime Requests.',
            'points' => [
                'Leave types are configured as Paid or Unpaid.',
                'Paid leaves validate and deduct from Leave Credits; unpaid leaves deduct in payroll.',
                'Approved Overtime Requests flow straight into payroll computation.',
            ],
        ],
        [
            'number' => 10,
            'title' => 'Payroll & Compensation: Runs, Loans & 13th Month',
            'duration' => '45 sec',
            'path' => '/admin/payroll-runs',
            'url' => url('/admin/payroll-runs'),
            'selector' => '.fi-ta-ctn, .fi-header',
            'cue' => 'Open a Payroll Run to show deductions, Payslip PDF, and 13th Month Pay.',
            'points' => [
                'Select a cutoff period to auto-compute basic pay, absences, overtime, and Employee Loans.',
                'Applies SSS, PhilHealth, Pag-IBIG, and BIR Withholding Tax from configurable rate tables.',
                'Supports individual Payslip PDF downloads, bank export, and 13th Month Pay.',
            ],
        ],
        [
            'number' => 11,
            'title' => 'Performance & Training: Evaluations & Programs',
            'duration' => '25 sec',
            'path' => '/admin/performance-evaluations',
            'url' => url('/admin/performance-evaluations'),
            'selector' => '.fi-header, .fi-ta-ctn',
            'cue' => 'Point out Evaluations, Rankings, and Training Programs.',
            'points' => [
                'Managers score employees against structured criteria per Evaluation Period.',
                'Generates Performance Rankings and tracks Training Program completions.',
            ],
        ],
        [
            'number' => 12,
            'title' => 'Recruitment: Job Postings & Applicants',
            'duration' => '25 sec',
            'path' => '/admin/job-postings',
            'url' => url('/admin/job-postings'),
            'selector' => '.fi-header, .fi-ta-ctn',
            'cue' => 'Show Job Postings per entity and Applicant pipeline.',
            'points' => [
                'Publish Job Postings per company and track Job Applicants from application to hire.',
                'Keeps recruitment and employee 201 onboarding connected in one system.',
            ],
        ],
        [
            'number' => 13,
            'title' => 'System & Compliance: Reports, Audit Logs & Settings',
            'duration' => '30 sec',
            'path' => '/admin/reports-center',
            'url' => url('/admin/reports-center'),
            'selector' => '.fi-header, .fi-page-content',
            'cue' => 'Show the 4 Reports Center exports and Owner-only governance.',
            'points' => [
                'Reports Center exports Headcount, Attendance, Statutory Remittance, and Leave Utilization (Excel/PDF).',
                'Activity Audit Logs, User/Role permissions, and System Settings are strictly Owner-only.',
            ],
        ],
        [
            'number' => 14,
            'title' => 'Employee Self-Service Portal & Closing',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'cue' => 'Open User Menu -> Employee Portal (/portal), then close.',
            'points' => [
                'Employees log in to /portal to view their Digital QR ID, DTR logs, leave balances, payslips, and rankings.',
                'Eliminates manual follow-ups with HR.',
                'That completes my Multi-Company HRIS—thank you, and I am ready for your questions.',
            ],
        ],
    ];
@endphp

@if ($canUseTour)
    <div
        id="km100-system-tour"
        x-data="{
            open: false,
            minimized: false,
            positioned: false,
            stepIndex: 0,
            copied: false,
            steps: @js($tourSteps),
            spotlightRect: null,
            popoverStyle: '',
            normalizePath(p) {
                return (p || '').replace(/\/+$/, '') || '/';
            },
            init() {
                window.addEventListener('km100-start-tour', () => this.start(0));
                window.addEventListener('resize', () => { if (this.open && !this.minimized) this.position(); });
                window.addEventListener('scroll', () => { if (this.open && !this.minimized) this.position(); }, true);
                window.addEventListener('keydown', (e) => {
                    if (!this.open || this.minimized) return;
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
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(true), 90)));
                    } else if (!hasSeen && this.normalizePath(window.location.pathname) === '/admin') {
                        this.stepIndex = 0;
                        this.open = true;
                        this.positioned = false;
                        localStorage.setItem('km100_tour_active', '1');
                        localStorage.setItem('km100_tour_step', '0');
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(true), 120)));
                    }
                } catch (e) {}
            },
            get current() {
                return this.steps[this.stepIndex] || this.steps[0];
            },
            start(idx = 0) {
                this.stepIndex = idx;
                this.minimized = false;
                try {
                    localStorage.setItem('km100_tour_active', '1');
                    localStorage.setItem('km100_tour_step', String(idx));
                } catch (e) {}

                const target = this.steps[idx];
                if (target && this.normalizePath(window.location.pathname) !== this.normalizePath(target.path)) {
                    this.positioned = false;
                    window.location.assign(target.url);
                    return;
                }

                this.open = true;
                this.positioned = false;
                this.$nextTick(() => requestAnimationFrame(() => this.position(true)));
            },
            goTo(idx) {
                if (idx < 0 || idx >= this.steps.length) return;
                this.stepIndex = idx;
                this.minimized = false;
                this.copied = false;
                try {
                    localStorage.setItem('km100_tour_active', '1');
                    localStorage.setItem('km100_tour_step', String(idx));
                } catch (e) {}

                const target = this.steps[idx];
                if (target && this.normalizePath(window.location.pathname) !== this.normalizePath(target.path)) {
                    this.positioned = false;
                    window.location.assign(target.url);
                    return;
                }

                this.$nextTick(() => requestAnimationFrame(() => this.position(true)));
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
                setTimeout(() => { this.open = false; this.minimized = false; }, 160);
                try {
                    localStorage.removeItem('km100_tour_active');
                    localStorage.removeItem('km100_tour_step');
                    localStorage.setItem('km100_tour_seen', '1');
                } catch (e) {}
            },
            copyScript() {
                if (navigator.clipboard && this.current && this.current.points) {
                    navigator.clipboard.writeText(this.current.points.map((p) => '• ' + p).join('\n'));
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 1600);
                }
            },
            position(allowScroll = false) {
                const step = this.current;
                if (!step) return;

                const vw = window.innerWidth;
                const vh = window.innerHeight;
                const cardEl = this.$refs.card;
                const cardW = Math.min(430, vw - 24);
                const cardH = cardEl ? Math.min(cardEl.offsetHeight || 380, vh - 24) : 380;

                let el = null;
                if (step.selector) {
                    const candidates = Array.from(document.querySelectorAll(step.selector));
                    el = candidates.find((node) => {
                        const r = node.getBoundingClientRect();
                        const huge = r.height > vh * 0.68 && r.width > vw * 0.55;
                        return r.width > 0 && r.height > 0 && !huge;
                    }) || candidates.find((node) => {
                        const r = node.getBoundingClientRect();
                        return r.width > 0 && r.height > 0;
                    }) || null;
                }

                if (el) {
                    const initialRect = el.getBoundingClientRect();
                    if (allowScroll && (initialRect.top < 64 || initialRect.bottom > vh - 32)) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        setTimeout(() => this.position(false), 260);
                        return;
                    }

                    const rect = el.getBoundingClientRect();
                    const isHuge = rect.height > vh * 0.68 && rect.width > vw * 0.55;

                    if (!isHuge) {
                        const pad = 6;
                        this.spotlightRect = {
                            top: Math.max(4, rect.top - pad),
                            left: Math.max(4, rect.left - pad),
                            width: Math.min(vw - 8, rect.width + pad * 2),
                            height: Math.min(vh - 8, rect.height + pad * 2),
                        };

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
        class="pointer-events-none fixed inset-0 z-[9999]"
        role="dialog"
        aria-modal="false"
        aria-label="Interactive System Tour"
    >
        {{-- Spotlight Cutout Box (pointer-events-none so you can click the highlighted UI!) --}}
        <div
            x-show="spotlightRect && !minimized"
            class="pointer-events-none fixed rounded-xl ring-2 ring-white transition-all duration-300 ease-out"
            :class="positioned ? 'opacity-100' : 'opacity-0'"
            :style="spotlightRect
                ? `top:${spotlightRect.top}px;left:${spotlightRect.left}px;width:${spotlightRect.width}px;height:${spotlightRect.height}px;box-shadow:0 0 0 4px rgba(59,130,246,0.75), 0 0 0 9999px rgba(15,23,42,0.52);`
                : ''"
        ></div>

        {{-- Minimized Floating Pill --}}
        <button
            type="button"
            x-show="minimized"
            @click="minimized = false; $nextTick(() => position(false))"
            class="km-focus-ring pointer-events-auto fixed bottom-5 right-5 z-20 inline-flex items-center gap-2 rounded-full border border-primary-300 bg-white px-4 py-2 text-xs font-bold text-gray-900 shadow-xl transition hover:bg-primary-50 dark:border-primary-500/40 dark:bg-gray-900 dark:text-white dark:hover:bg-gray-800"
        >
            <span class="inline-flex h-5 items-center rounded-full bg-primary-600 px-2 text-[11px] font-bold tabular-nums text-white"
                  x-text="`${stepIndex + 1}/${steps.length}`"></span>
            <span class="max-w-44 truncate" x-text="current.title"></span>
            <span class="text-primary-600 dark:text-primary-400">Expand ↑</span>
        </button>

        {{-- Floating Tour Popover Card --}}
        <div
            x-ref="card"
            x-show="!minimized"
            class="pointer-events-auto fixed z-10 flex max-h-[calc(100vh-24px)] flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-2xl transition-all duration-300 ease-out dark:border-white/15 dark:bg-gray-900"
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

                <div class="flex items-center gap-1">
                    <button
                        type="button"
                        @click="minimized = true"
                        class="km-focus-ring rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                        aria-label="Minimize tour"
                        title="Minimize tour"
                    >
                        <x-filament::icon icon="heroicon-o-minus" class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        @click="finish()"
                        class="km-focus-ring rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                        aria-label="Close tour"
                        title="End tour"
                    >
                        <x-filament::icon icon="heroicon-o-x-mark" class="h-4 w-4" />
                    </button>
                </div>
            </div>

            {{-- Title --}}
            <h3 class="mt-2.5 text-base font-bold text-gray-900 dark:text-white" x-text="current.title"></h3>

            {{-- Cue --}}
            <p class="mt-1 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-900 dark:bg-amber-500/10 dark:text-amber-200"
               x-text="current.cue"></p>

            {{-- Talking Points (Bullets) --}}
            <div class="mt-3 min-h-0 flex-1 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm leading-relaxed text-gray-900 dark:border-white/10 dark:bg-gray-950/70 dark:text-gray-100">
                <ul class="space-y-1.5">
                    <template x-for="(point, pIdx) in (current.points || [])" :key="pIdx">
                        <li class="flex items-start gap-2">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-primary-600 dark:bg-primary-400"></span>
                            <span x-text="point"></span>
                        </li>
                    </template>
                </ul>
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
