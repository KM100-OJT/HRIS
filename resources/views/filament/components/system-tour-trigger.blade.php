@php
    $user = auth()->user();
    $canUseTour = $user instanceof \App\Models\User
        && $user->hasAnyRole([\App\Enums\RoleName::Owner->value, \App\Enums\RoleName::HrAdmin->value]);
@endphp

@if ($canUseTour)
    <button
        id="km100-tour-trigger"
        type="button"
        onclick="window.dispatchEvent(new CustomEvent('km100-start-tour'))"
        aria-label="Quick Guide"
        title="Quick Guide"
        class="km-focus-ring inline-flex h-8 w-8 items-center justify-center rounded-md text-zinc-400 opacity-35 transition hover:bg-zinc-100 hover:text-zinc-600 hover:opacity-100 dark:text-zinc-500 dark:hover:bg-zinc-800 dark:hover:text-zinc-300"
    >
        <x-filament::icon icon="heroicon-o-question-mark-circle" class="h-4 w-4" />
    </button>
@endif
