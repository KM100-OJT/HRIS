<x-filament-panels::page>
    @php
        $steps = $this->getSteps();
        $faqs = $this->getFaqCheatSheet();
    @endphp

    <div
        x-data="{
            activeStep: 1,
            viewMode: 'step',
            completed: [],
            copiedKey: null,
            init() {
                try {
                    const saved = localStorage.getItem('km100_walkthrough_completed');
                    if (saved) {
                        this.completed = JSON.parse(saved);
                    }
                    const savedStep = localStorage.getItem('km100_walkthrough_active');
                    if (savedStep) {
                        const parsed = parseInt(savedStep, 10);
                        if (parsed >= 1 && parsed <= {{ count($steps) }}) {
                            this.activeStep = parsed;
                        }
                    }
                } catch (e) {}
            },
            setActive(num) {
                this.activeStep = num;
                try {
                    localStorage.setItem('km100_walkthrough_active', String(num));
                } catch (e) {}
            },
            toggleComplete(num) {
                if (this.completed.includes(num)) {
                    this.completed = this.completed.filter((n) => n !== num);
                } else {
                    this.completed = [...this.completed, num];
                }
                try {
                    localStorage.setItem('km100_walkthrough_completed', JSON.stringify(this.completed));
                } catch (e) {}
            },
            isComplete(num) {
                return this.completed.includes(num);
            },
            resetProgress() {
                this.completed = [];
                this.setActive(1);
                try {
                    localStorage.removeItem('km100_walkthrough_completed');
                    localStorage.removeItem('km100_walkthrough_active');
                } catch (e) {}
            },
            copyText(text, key) {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text);
                }
                this.copiedKey = key;
                setTimeout(() => {
                    if (this.copiedKey === key) {
                        this.copiedKey = null;
                    }
                }, 1800);
            },
            get progressPercent() {
                return Math.round((this.completed.length / {{ count($steps) }}) * 100);
            }
        }"
        class="space-y-6"
    >
        {{-- Top Progress & Mode Bar --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center rounded-md bg-primary-50 px-2.5 py-1 text-xs font-semibold text-primary-700 ring-1 ring-inset ring-primary-600/20 dark:bg-primary-500/10 dark:text-primary-400 dark:ring-primary-400/20">
                            70% English / 30% Cebuano
                        </span>
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                            Est. Total Time: ~4 min 30 sec
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Practice each step, check it off as you go, and click <span class="font-semibold text-gray-900 dark:text-white">Open Screen</span> to jump directly to the live module in a new tab.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-white/10 dark:bg-gray-800">
                        <button
                            type="button"
                            @click="viewMode = 'step'"
                            :class="viewMode === 'step' ? 'bg-white text-gray-900 shadow-xs dark:bg-gray-700 dark:text-white' : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
                            class="km-focus-ring rounded-md px-3 py-1.5 text-xs font-semibold transition"
                        >
                            Step-by-Step
                        </button>
                        <button
                            type="button"
                            @click="viewMode = 'all'"
                            :class="viewMode === 'all' ? 'bg-white text-gray-900 shadow-xs dark:bg-gray-700 dark:text-white' : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'"
                            class="km-focus-ring rounded-md px-3 py-1.5 text-xs font-semibold transition"
                        >
                            All 7 Steps
                        </button>
                    </div>

                    <button
                        type="button"
                        @click="resetProgress()"
                        class="km-focus-ring inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                    >
                        <x-filament::icon icon="heroicon-o-arrow-path" class="h-4 w-4" />
                        Reset Progress
                    </button>
                </div>
            </div>

            {{-- Progress Bar --}}
            <div class="mt-4">
                <div class="mb-1.5 flex items-center justify-between text-xs font-medium">
                    <span class="text-gray-700 dark:text-gray-300">
                        Practice Progress: <span class="font-bold tabular-nums text-gray-900 dark:text-white" x-text="completed.length + ' / {{ count($steps) }}'"></span> steps ready
                    </span>
                    <span class="tabular-nums text-primary-600 dark:text-primary-400" x-text="progressPercent + '%'"></span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                    <div
                        class="h-full rounded-full bg-primary-600 transition-all duration-300 dark:bg-primary-500"
                        :style="'width: ' + progressPercent + '%'"
                    ></div>
                </div>
            </div>
        </div>

        {{-- Demo Credentials Quick Reference --}}
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Owner / Super Admin Login</p>
                    <p class="mt-0.5 font-mono text-sm text-gray-900 dark:text-white">superadmin@gmail.com <span class="text-gray-400">/</span> Password123!</p>
                </div>
                <button
                    type="button"
                    @click="copyText('superadmin@gmail.com', 'owner')"
                    class="km-focus-ring rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-gray-800"
                >
                    <span x-text="copiedKey === 'owner' ? 'Copied' : 'Copy Email'"></span>
                </button>
            </div>
            <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-xs dark:border-white/10 dark:bg-gray-900">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">HR Admin Login</p>
                    <p class="mt-0.5 font-mono text-sm text-gray-900 dark:text-white">hr@gmail.com <span class="text-gray-400">/</span> Password123!</p>
                </div>
                <button
                    type="button"
                    @click="copyText('hr@gmail.com', 'hr')"
                    class="km-focus-ring rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-gray-800"
                >
                    <span x-text="copiedKey === 'hr' ? 'Copied' : 'Copy Email'"></span>
                </button>
            </div>
        </div>

        {{-- Step Pills Navigation (visible in Step-by-Step mode) --}}
        <div x-show="viewMode === 'step'" class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-7">
            @foreach ($steps as $step)
                <button
                    type="button"
                    @click="setActive({{ $step['number'] }})"
                    :class="activeStep === {{ $step['number'] }}
                        ? 'border-primary-600 bg-primary-50 text-primary-900 ring-1 ring-primary-600 dark:border-primary-400 dark:bg-primary-500/15 dark:text-white dark:ring-primary-400'
                        : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800'"
                    class="km-focus-ring flex flex-col items-start rounded-xl border p-3 text-left transition"
                >
                    <div class="flex w-full items-center justify-between">
                        <span class="text-xs font-bold tabular-nums opacity-75">Step {{ $step['number'] }}</span>
                        <span
                            x-show="isComplete({{ $step['number'] }})"
                            class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white"
                            aria-label="Practiced"
                        >
                            ✓
                        </span>
                    </div>
                    <span class="mt-1 line-clamp-2 text-xs font-semibold">{{ $step['title'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Walkthrough Step Cards --}}
        <div class="space-y-4">
            @foreach ($steps as $step)
                <div
                    x-show="viewMode === 'all' || activeStep === {{ $step['number'] }}"
                    x-cloak
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900"
                >
                    {{-- Card Header --}}
                    <div class="flex flex-col gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                        <div class="flex items-start gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-600 text-sm font-bold text-white tabular-nums">
                                {{ $step['number'] }}
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                                        {{ $step['title'] }}
                                    </h2>
                                    <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $step['duration'] }}
                                    </span>
                                </div>
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                    Screen: {{ $step['screenLabel'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                @click="toggleComplete({{ $step['number'] }})"
                                :class="isComplete({{ $step['number'] }})
                                    ? 'border-emerald-600 bg-emerald-50 text-emerald-800 dark:border-emerald-500 dark:bg-emerald-500/15 dark:text-emerald-300'
                                    : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700'"
                                class="km-focus-ring inline-flex items-center gap-1.5 rounded-lg border px-3 py-2 text-xs font-semibold transition"
                            >
                                <span x-text="isComplete({{ $step['number'] }}) ? '✓ Practiced' : 'Mark as Practiced'"></span>
                            </button>

                            @foreach ($step['links'] as $link)
                                <a
                                    href="{{ $link['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="km-focus-ring inline-flex items-center gap-1.5 rounded-lg bg-primary-600 px-3 py-2 text-xs font-semibold text-white hover:bg-primary-500"
                                >
                                    <span>{{ $link['label'] }}</span>
                                    <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-3.5 w-3.5" />
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Card Body: Script + Cues --}}
                    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-3">
                        <div class="lg:col-span-2">
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Spoken Script (Read Aloud)
                                </span>
                                <button
                                    type="button"
                                    @click="copyText(@js($step['script']), 'script-{{ $step['number'] }}')"
                                    class="km-focus-ring text-xs font-semibold text-primary-600 hover:underline dark:text-primary-400"
                                >
                                    <span x-text="copiedKey === 'script-{{ $step['number'] }}' ? 'Copied!' : 'Copy Script'"></span>
                                </button>
                            </div>
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-base leading-relaxed text-gray-900 dark:border-white/10 dark:bg-gray-950/60 dark:text-gray-100">
                                "{{ $step['script'] }}"
                            </div>
                        </div>

                        <div class="rounded-xl border border-amber-200/80 bg-amber-50/70 p-4 dark:border-amber-500/20 dark:bg-amber-500/10">
                            <p class="text-xs font-bold uppercase tracking-wider text-amber-900 dark:text-amber-300">
                                What to Click / Show
                            </p>
                            <ul class="mt-2.5 space-y-2 text-sm text-amber-950 dark:text-amber-100">
                                @foreach ($step['cues'] as $cue)
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-600 dark:bg-amber-400"></span>
                                        <span>{{ $cue }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Step Footer Prev/Next (in Step-by-Step mode) --}}
                    <div x-show="viewMode === 'step'" class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-white/10">
                        <button
                            type="button"
                            @click="if (activeStep > 1) setActive(activeStep - 1)"
                            :disabled="activeStep === 1"
                            class="km-focus-ring inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-white/10 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        >
                            ← Previous Step
                        </button>

                        <span class="text-xs font-medium tabular-nums text-gray-500 dark:text-gray-400">
                            Step {{ $step['number'] }} of {{ count($steps) }}
                        </span>

                        <button
                            type="button"
                            @click="if (activeStep < {{ count($steps) }}) setActive(activeStep + 1)"
                            :disabled="activeStep === {{ count($steps) }}"
                            class="km-focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gray-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-gray-800 disabled:cursor-not-allowed disabled:opacity-40 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-200"
                        >
                            Next Step →
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Q&A Cheat Sheet --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-white/10 dark:bg-gray-900">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">
                Q&amp;A Cheat Sheet (Quick Answers for Panel / Clients)
            </h3>
            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($faqs as $faq)
                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-950/50">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $faq['question'] }}</p>
                        <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-300">{{ $faq['answer'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-filament-panels::page>
