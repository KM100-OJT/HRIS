@php
    $user = auth()->user();
    $canUseTour = $user instanceof \App\Models\User
        && $user->hasAnyRole([\App\Enums\RoleName::Owner->value, \App\Enums\RoleName::HrAdmin->value]);
@endphp

@if ($canUseTour)
    <button
        type="button"
        onclick="window.dispatchEvent(new CustomEvent('km100-start-tour'))"
        title="Start interactive presentation tour"
        class="km-focus-ring inline-flex items-center gap-1.5 rounded-md border border-primary-200 bg-primary-50 px-2.5 py-1.5 text-xs font-semibold text-primary-700 shadow-2xs transition hover:bg-primary-100 dark:border-primary-500/30 dark:bg-primary-500/15 dark:text-primary-300 dark:hover:bg-primary-500/25"
    >
        <x-filament::icon icon="heroicon-o-sparkles" class="h-3.5 w-3.5 shrink-0" />
        <span class="hidden sm:inline">System Tour</span>
    </button>
@endif
