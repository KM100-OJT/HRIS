<div>
    @if ($isOwner)
        <button
            type="button"
            wire:click="toggle"
            title="{{ $isViewMode ? 'View-Only Mode is active (click to restore full access)' : 'Switch to View-Only Mode (hide create/edit/delete)' }}"
            aria-pressed="{{ $isViewMode ? 'true' : 'false' }}"
            class="km-focus-ring inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1.5 text-xs font-semibold shadow-2xs transition {{ $isViewMode
                ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-300 dark:hover:bg-amber-500/25'
                : 'border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700' }}"
        >
            <x-filament::icon icon="heroicon-o-eye" class="h-3.5 w-3.5 shrink-0" />
            <span class="hidden sm:inline">{{ $isViewMode ? 'View Only' : 'View Mode' }}</span>
        </button>
    @endif
</div>
