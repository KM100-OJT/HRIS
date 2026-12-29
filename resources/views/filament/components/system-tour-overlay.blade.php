@php
    $user = auth()->user();
    $canUseTour = $user instanceof \App\Models\User
        && $user->hasAnyRole([\App\Enums\RoleName::Owner->value, \App\Enums\RoleName::HrAdmin->value]);

    $tourSteps = [
        [
            'number' => 1,
            'title' => 'Dashboard KPIs & Multi-Company Overview',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-wi-stats-overview, .fi-sidebar-header',
            'cue' => 'Point to the 4 KPI cards: Active Entities, Departments, Positions, and 201 Headcount.',
            'points' => [
                'These 4 live KPI cards give an instant snapshot of the active scope: Entities (or Pending Approvals), Active Departments, Active Positions, and Employee 201 Headcount.',
                'I built one centralized, live-hosted HRIS for the KM100 Group (STC, Knoah Mari, Red Goose, and PETC) to replace separate spreadsheets per company.',
                'All 4 KPI totals update automatically as you switch companies or manage records.',
            ],
        ],
        [
            'number' => 2,
            'title' => 'Unified Login, Roles & Company Switcher',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '#km100-entity-switcher',
            'unionSelectors' => ['#km100-entity-switcher', '.fi-user-menu'],
            'points' => [
                'One unified login routes users by role (User Menu): Owner (full access), HR Admin (operations only), Employee (/portal), and Attendance Kiosk.',
                'This Company Switcher toggles between All Operating Businesses and any single entity.',
                'Picking Red Goose or STC instantly scopes all tables, KPIs, charts, and brand theme to that company.',
            ],
        ],
        [
            'number' => 3,
            'title' => 'Core HR (Employees, Issued IDs, Announcements, Discipline)',
            'duration' => '45 sec',
            'path' => '/admin/employees',
            'url' => url('/admin/employees'),
            'selector' => 'a[href$="/admin/employees"]',
            'highlightGroup' => true,
            'cue' => 'Show Employees (7 tabs), then click Issued IDs, Announcements, or Disciplinary Records in Core HR.',
            'points' => [
                'Employees: complete 201 files in 7 tabs (Personal, Employment, Gov IDs AES-256 encrypted, Contacts & Background, 201 Files, Movements & Exit, Portal) + Excel export.',
                'Issued IDs: generates CR80 QR ID cards with Print PDF and instant Revoke for lost/resigned cards.',
                'Announcements & Disciplinary Records: broadcast company/group updates to /portal and log confidential NTEs/warnings.',
            ],
        ],
        [
            'number' => 4,
            'title' => 'Organization (Entities, Departments, Positions)',
            'duration' => '25 sec',
            'path' => '/admin/entities',
            'url' => url('/admin/entities'),
            'selector' => 'a[href$="/admin/entities"]',
            'highlightGroup' => true,
            'cue' => 'Show the Organization group in the sidebar: Entities, Departments, and Positions.',
            'points' => [
                'Organization includes Entities, Departments, and Positions.',
                'Entities (shown here) store each company\'s logo, corporate profile, TIN, and government employer numbers.',
                'Departments and Positions are scoped per company so every employee is assigned cleanly.',
            ],
        ],
        [
            'number' => 5,
            'title' => 'Time & Leave (Attendance, Leaves, Credits, Overtime)',
            'duration' => '45 sec',
            'path' => '/admin/attendance',
            'url' => url('/admin/attendance'),
            'selector' => 'a[href$="/admin/attendance"]',
            'highlightGroup' => true,
            'cue' => 'Demo the QR Scanner / Camera here, then mention Leave Requests, Leave Credits, and Overtime.',
            'points' => [
                'QR Attendance: employees scan via USB scanner or 16:9 webcam; 1st scan = Time-In, 2nd scan (after 60s) = Time-Out, auto-computing late, undertime, and OT.',
                'Schedules & Holidays: interactive shift calendar per employee plus Philippine holiday rules.',
                'Leave Requests, Credits & Overtime: Paid leaves check Leave Credits; Unpaid leaves deduct in payroll; approved OT flows into pay.',
            ],
        ],
        [
            'number' => 6,
            'title' => 'Payroll & Compensation (Runs, Loans, 13th Month)',
            'duration' => '45 sec',
            'path' => '/admin/payroll-runs',
            'url' => url('/admin/payroll-runs'),
            'selector' => 'a[href$="/admin/payroll-runs"]',
            'highlightGroup' => true,
            'cue' => 'Open a Payroll Run to show Payslip PDF and Export Bank File (CSV).',
            'points' => [
                'Payroll Runs: auto-computes basic pay, absences, late/OT, and Employee Loans per cutoff.',
                'Applies SSS, PhilHealth, Pag-IBIG, and BIR Withholding Tax (TRAIN Law) from configurable tables.',
                'Supports Payslip PDF downloads, Export Bank File (CSV) for corporate bank upload, and 13th Month Pay.',
            ],
        ],
        [
            'number' => 7,
            'title' => 'Performance & Training (Evaluations, Rankings, Training)',
            'duration' => '25 sec',
            'path' => '/admin/performance-evaluations',
            'url' => url('/admin/performance-evaluations'),
            'selector' => 'a[href$="/admin/performance-evaluations"]',
            'highlightGroup' => true,
            'cue' => 'Point to Performance & Training in the sidebar: Evaluations, Periods, Rankings, Programs.',
            'points' => [
                'Performance Evaluations score employees against structured KPIs per Evaluation Period.',
                'Combines with attendance, training, and discipline into the 5-factor Group Top Performers Leaderboard.',
                'Training Programs track employee certifications and completion scores.',
            ],
        ],
        [
            'number' => 8,
            'title' => 'Recruitment (Job Postings & Job Applicants)',
            'duration' => '25 sec',
            'path' => '/admin/job-postings',
            'url' => url('/admin/job-postings'),
            'selector' => 'a[href$="/admin/job-postings"]',
            'highlightGroup' => true,
            'cue' => 'Point to Job Postings and Job Applicants under Recruitment.',
            'points' => [
                'Recruitment handles external hiring through Job Postings and Job Applicants (Applied → Interview → Offer → Hired).',
                'Hired applicants convert directly into new Employee 201 records.',
                'Existing employees promoted or transferred across companies use Movements & Exit instead.',
            ],
        ],
        [
            'number' => 9,
            'title' => 'System & Compliance (Reports Center & Audit Logs)',
            'duration' => '25 sec',
            'path' => '/admin/reports-center',
            'url' => url('/admin/reports-center'),
            'selector' => 'a[href$="/admin/reports-center"]',
            'highlightGroup' => true,
            'points' => [
                'Reports Center exports Headcount, Attendance, Statutory Remittance, and Leave Utilization in Excel or PDF.',
                'Activity Audit Logs record system actions and are strictly restricted to the Owner role (along with Users, Roles, and Settings).',
            ],
        ],
        [
            'number' => 10,
            'title' => 'Employee Self-Service Portal & Closing',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'selector' => '.fi-user-menu',
            'points' => [
                'From the User Menu (or /portal), employees view their own Digital QR ID, DTR logs, Leave Balances, Payslips, and Rankings.',
                'Eliminates manual follow-ups with HR for payslip copies or leave balances.',
                'That completes my Multi-Company HRIS—thank you, and I am now open for your questions.',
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

                if (el && step.highlightGroup) {
                    const group = el.closest('.fi-sidebar-group');
                    if (group) {
                        el = group;
                    }
                }

                let rect = null;
                if (Array.isArray(step.unionSelectors) && step.unionSelectors.length > 0) {
                    const rects = step.unionSelectors
                        .map((sel) => document.querySelector(sel))
                        .filter((node) => node)
                        .map((node) => node.getBoundingClientRect())
                        .filter((r) => r.width > 0 && r.height > 0);
                    if (rects.length > 0) {
                        const top = Math.min(...rects.map((r) => r.top));
                        const left = Math.min(...rects.map((r) => r.left));
                        const right = Math.max(...rects.map((r) => r.right));
                        const bottom = Math.max(...rects.map((r) => r.bottom));
                        rect = { top, left, right, bottom, width: right - left, height: bottom - top };
                    }
                }

                if (el || rect) {
                    const initialRect = rect || el.getBoundingClientRect();
                    if (allowScroll && el && (initialRect.top < 64 || initialRect.bottom > vh - 32)) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        setTimeout(() => this.position(false), 260);
                        return;
                    }

                    rect = rect || el.getBoundingClientRect();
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
        {{-- Spotlight Highlight Ring (no dim/blur backdrop so the whole screen stays clear & demo-ready) --}}
        <div
            x-show="spotlightRect && !minimized"
            class="pointer-events-none fixed rounded-xl ring-2 ring-primary-500 transition-all duration-300 ease-out"
            :class="positioned ? 'opacity-100' : 'opacity-0'"
            :style="spotlightRect
                ? `top:${spotlightRect.top}px;left:${spotlightRect.left}px;width:${spotlightRect.width}px;height:${spotlightRect.height}px;box-shadow:0 0 0 4px rgba(59,130,246,0.28);`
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
