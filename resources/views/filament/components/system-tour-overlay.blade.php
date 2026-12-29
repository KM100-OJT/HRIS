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
                    'text' => 'Activity Audit Logs, Users, Roles, and System Settings are strictly restricted to the Owner role.',
                    'targets' => [
                        $nav('/admin/activity-logs'),
                        $nav('/admin/users'),
                        $nav('/admin/roles'),
                        $nav('/admin/system-settings'),
                    ],
                ],
            ],
        ],
        [
            'number' => 10,
            'title' => 'Employee Self-Service Portal & Closing',
            'duration' => '30 sec',
            'path' => '/admin',
            'url' => url('/admin'),
            'points' => [
                [
                    'text' => 'From the User Menu (or /portal), employees view their own Digital QR ID, DTR logs, Leave Balances, Payslips, and Rankings.',
                    'targets' => ['.fi-user-menu'],
                ],
                [
                    'text' => 'This eliminates manual follow-ups with HR for payslip copies or leave balances.',
                    'targets' => ['.fi-user-menu'],
                ],
                [
                    'text' => 'That completes my Multi-Company HRIS—thank you, and I am now open for your questions.',
                    'targets' => [],
                ],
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
            activePoint: 0,
            copied: false,
            steps: @js($tourSteps),
            spotlightRects: [],
            popoverStyle: '',
            lastPos: null,
            normalizePath(p) {
                return (p || '').replace(/\/+$/, '') || '/';
            },
            normalizeText(t) {
                return (t || '').replace(/\s+/g, ' ').trim().toLowerCase();
            },
            isVisible(el) {
                const r = el.getBoundingClientRect();
                return r.width > 0 && r.height > 0;
            },
            expandSidebarFor(el) {
                const group = el.closest('.fi-sidebar-group');
                if (!group || group.dataset.tourExpanded === '1') return;
                group.dataset.tourExpanded = '1';
                const btn = group.querySelector('.fi-sidebar-group-btn') || group.querySelector('button');
                if (btn) {
                    btn.click();
                    setTimeout(() => this.position(false), 340);
                }
            },
            resolveTarget(target) {
                let el = null;

                if (typeof target === 'string') {
                    const list = Array.from(document.querySelectorAll(target));
                    el = list.find((n) => this.isVisible(n)) || null;
                    if (!el && list.length > 0) {
                        this.expandSidebarFor(list[0]);
                    }
                } else if (target && target.text) {
                    const needle = this.normalizeText(target.text);
                    const pool = Array.from(document.querySelectorAll('h1, h2, h3, h4, th, button, a, label, p, span'));
                    el = pool.find((n) => {
                        if (n.closest('#km100-system-tour') || !this.isVisible(n)) return false;
                        const t = this.normalizeText(n.textContent);
                        return t.length < 140 && t.includes(needle);
                    }) || null;
                    if (el && target.closest) {
                        el = el.closest(target.closest) || el;
                    }
                }

                return el;
            },
            init() {
                window.addEventListener('km100-start-tour', () => this.start(0));
                window.addEventListener('resize', () => { if (this.open && !this.minimized) this.position(false); });
                window.addEventListener('scroll', () => { if (this.open && !this.minimized) this.position(false); }, true);
                window.addEventListener('keydown', (e) => {
                    if (!this.open || this.minimized) return;
                    if (e.key === 'Escape') this.finish();
                    if (e.key === 'ArrowRight') this.next();
                    if (e.key === 'ArrowLeft') this.prev();
                    if (e.key === 'ArrowDown') { e.preventDefault(); this.selectPoint(this.activePoint + 1, true); }
                    if (e.key === 'ArrowUp') { e.preventDefault(); this.selectPoint(this.activePoint - 1, true); }
                });

                try {
                    const isActive = localStorage.getItem('km100_tour_active') === '1';
                    const hasSeen = localStorage.getItem('km100_tour_seen') === '1';
                    const savedIdx = parseInt(localStorage.getItem('km100_tour_step') || '0', 10);

                    if (isActive && savedIdx >= 0 && savedIdx < this.steps.length) {
                        this.stepIndex = savedIdx;
                        this.activePoint = 0;
                        this.open = true;
                        this.positioned = false;
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(true), 350)));
                    } else if (!hasSeen && this.normalizePath(window.location.pathname) === '/admin') {
                        this.stepIndex = 0;
                        this.activePoint = 0;
                        this.open = true;
                        this.positioned = false;
                        localStorage.setItem('km100_tour_active', '1');
                        localStorage.setItem('km100_tour_step', '0');
                        this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(true), 450)));
                    }
                } catch (e) {}
            },
            get current() {
                return this.steps[this.stepIndex] || this.steps[0];
            },
            start(idx = 0) {
                this.goTo(idx);
                this.open = true;
            },
            goTo(idx) {
                if (idx < 0 || idx >= this.steps.length) return;
                this.stepIndex = idx;
                this.activePoint = 0;
                this.minimized = false;
                this.copied = false;
                this.lastPos = null;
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

                this.positioned = false;
                this.$nextTick(() => requestAnimationFrame(() => setTimeout(() => this.position(true), 120)));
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
            selectPoint(idx, scroll = true) {
                const total = (this.current.points || []).length;
                if (idx < 0 || idx >= total) return;
                this.activePoint = idx;
                this.$nextTick(() => this.position(scroll));
            },
            finish() {
                this.positioned = false;
                setTimeout(() => { this.open = false; this.minimized = false; this.spotlightRects = []; }, 160);
                try {
                    localStorage.removeItem('km100_tour_active');
                    localStorage.removeItem('km100_tour_step');
                    localStorage.setItem('km100_tour_seen', '1');
                } catch (e) {}
            },
            copyScript() {
                if (navigator.clipboard && this.current && this.current.points) {
                    navigator.clipboard.writeText(this.current.points.map((p) => '• ' + p.text).join('\n'));
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 1600);
                }
            },
            position(allowScroll = false) {
                const step = this.current;
                if (!step) return;

                const vh = window.innerHeight;
                const point = (step.points || [])[this.activePoint] || null;
                const targets = point && Array.isArray(point.targets) ? point.targets : [];
                const els = targets.map((t) => this.resolveTarget(t)).filter((n) => n);

                if (allowScroll && els.length > 0) {
                    const first = els[0];
                    const r = first.getBoundingClientRect();
                    if (r.top < 76 || r.bottom > vh - 40) {
                        first.style.scrollMarginTop = '92px';
                        first.scrollIntoView({ behavior: 'smooth', block: r.height > vh * 0.6 ? 'start' : 'center' });
                        setTimeout(() => this.position(false), 420);
                    }
                }

                const vw = window.innerWidth;
                const pad = 5;
                this.spotlightRects = els
                    .map((n) => n.getBoundingClientRect())
                    .filter((r) => r.width > 0 && r.height > 0)
                    .map((r) => ({
                        top: Math.max(2, r.top - pad),
                        left: Math.max(2, r.left - pad),
                        width: Math.min(vw - 4, r.width + pad * 2),
                        height: Math.min(vh - 4, r.height + pad * 2),
                    }));

                this.placeCard();
            },
            placeCard() {
                const vw = window.innerWidth;
                const vh = window.innerHeight;
                const cardEl = this.$refs.card;
                const defaultW = Math.min(380, vw - 24);
                const estH = cardEl ? Math.min(cardEl.offsetHeight || 380, vh - 24) : 380;
                const margin = 16;
                const rects = this.spotlightRects;

                const clamp = (c, w, h) => ({
                    top: Math.max(12, Math.min(c.top, vh - h - 12)),
                    left: Math.max(8, Math.min(c.left, vw - w - 12)),
                });

                const overlapArea = (c, w, h) => rects.reduce((sum, r) => {
                    const ix = Math.max(0, Math.min(c.left + w, r.left + r.width) - Math.max(c.left, r.left));
                    const iy = Math.max(0, Math.min(c.top + h, r.top + r.height) - Math.max(c.top, r.top));
                    return sum + ix * iy;
                }, 0);

                if (this.lastPos) {
                    const clampedLast = clamp(this.lastPos, defaultW, estH);
                    if (overlapArea(clampedLast, defaultW, estH) === 0) {
                        this.lastPos = clampedLast;
                        this.popoverStyle = `top: ${clampedLast.top}px; left: ${clampedLast.left}px; width: ${defaultW}px;`;
                        this.positioned = true;
                        return;
                    }
                }

                const candidates = [];
                const sidebarRect = rects.find((r) => r.left < vw * 0.22);
                if (sidebarRect) {
                    candidates.push({
                        top: sidebarRect.top - 16,
                        left: sidebarRect.left + sidebarRect.width + 18,
                    });
                }

                if (rects.length > 0) {
                    const minLeft = Math.min(...rects.map((r) => r.left));
                    const maxRight = Math.max(...rects.map((r) => r.left + r.width));
                    const minTop = Math.min(...rects.map((r) => r.top));
                    const maxBottom = Math.max(...rects.map((r) => r.top + r.height));

                    candidates.push({ top: minTop, left: maxRight + margin });
                    candidates.push({ top: minTop, left: minLeft - defaultW - margin });
                    candidates.push({ top: maxBottom + margin, left: vw - defaultW - margin });
                    candidates.push({ top: maxBottom + margin, left: minLeft });
                    candidates.push({ top: minTop - estH - margin, left: vw - defaultW - margin });
                }

                candidates.push({ top: vh - estH - margin, left: vw - defaultW - margin });
                candidates.push({ top: 84, left: vw - defaultW - margin });
                candidates.push({ top: vh - estH - margin, left: 12 });
                candidates.push({ top: 84, left: 12 });

                let chosenW = defaultW;
                let chosen = clamp(candidates[0], defaultW, estH);
                let bestArea = overlapArea(chosen, defaultW, estH);

                for (const raw of candidates) {
                    const c = clamp(raw, defaultW, estH);
                    const area = overlapArea(c, defaultW, estH);
                    if (area === 0) {
                        chosen = c;
                        bestArea = 0;
                        break;
                    }
                    if (area < bestArea) {
                        chosen = c;
                        bestArea = area;
                    }
                }

                // If wide main content leaves no zero-overlap spot at 380px, fit cleanly inside the sidebar gutter
                if (bestArea > 0) {
                    const mainRects = rects.filter((r) => r.left >= 240);
                    const minMainLeft = mainRects.length > 0 ? Math.min(...mainRects.map((r) => r.left)) : 0;
                    if (minMainLeft >= 260) {
                        const fitW = Math.max(244, Math.min(360, minMainLeft - 18));
                        const fitH = Math.min(estH + 60, vh - 24);
                        const sidebarSpots = [
                            { top: 12, left: 8 },
                            { top: vh - fitH - 12, left: 8 },
                            { top: 76, left: 8 },
                        ];
                        for (const raw of sidebarSpots) {
                            const c = clamp(raw, fitW, fitH);
                            const area = overlapArea(c, fitW, fitH);
                            if (area < bestArea) {
                                chosen = c;
                                chosenW = fitW;
                                bestArea = area;
                                if (area === 0) break;
                            }
                        }
                    }
                }

                this.lastPos = { top: chosen.top, left: chosen.left };
                this.popoverStyle = `top: ${chosen.top}px; left: ${chosen.left}px; width: ${chosenW}px;`;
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
        {{-- Outline rings: one per UI element mentioned in the selected talking point (no dim/blur backdrop) --}}
        <template x-for="(r, rIdx) in spotlightRects" :key="rIdx">
            <div
                x-show="!minimized"
                class="pointer-events-none fixed rounded-xl ring-2 ring-primary-500 transition-all duration-300 ease-out"
                :class="positioned ? 'opacity-100' : 'opacity-0'"
                :style="`top:${r.top}px;left:${r.left}px;width:${r.width}px;height:${r.height}px;box-shadow:0 0 0 4px rgba(59,130,246,0.28);`"
            ></div>
        </template>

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
            class="pointer-events-auto fixed z-10 flex max-h-[calc(100vh-24px)] flex-col rounded-2xl border border-gray-200 bg-white p-4 shadow-2xl transition-all duration-300 ease-out dark:border-white/15 dark:bg-gray-900"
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

            {{-- Talking Points: click a point to outline exactly what it mentions --}}
            <div class="mt-3 min-h-0 flex-1 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-2 text-sm leading-relaxed text-gray-900 dark:border-white/10 dark:bg-gray-950/70 dark:text-gray-100">
                <ul class="space-y-1">
                    <template x-for="(point, pIdx) in (current.points || [])" :key="pIdx">
                        <li>
                            <button
                                type="button"
                                @click="selectPoint(pIdx, true)"
                                class="km-focus-ring flex w-full items-start gap-2 rounded-lg px-2 py-1.5 text-left transition"
                                :class="activePoint === pIdx
                                    ? 'bg-white text-gray-900 shadow-xs ring-1 ring-primary-300 dark:bg-primary-500/15 dark:text-white dark:ring-primary-500/40'
                                    : 'text-gray-600 hover:bg-white dark:text-gray-300 dark:hover:bg-white/5'"
                            >
                                <span
                                    class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold tabular-nums"
                                    :class="activePoint === pIdx ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200'"
                                    x-text="pIdx + 1"
                                ></span>
                                <span x-text="point.text"></span>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
            <p class="mt-1.5 text-center text-[11px] text-gray-400 dark:text-gray-500">Click a point (or press ↑ ↓) to outline what it mentions</p>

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
            <div class="mt-4 flex items-center justify-end gap-2 border-t border-gray-100 pt-3 dark:border-white/10">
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
