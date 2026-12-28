<?php

namespace App\Livewire;

use App\Enums\RoleName;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OwnerViewModeToggle extends Component
{
    public bool $isViewMode = false;

    public function mount(): void
    {
        $this->isViewMode = (bool) session('owner_view_mode', false);
    }

    public function toggle(): void
    {
        $user = Auth::user();

        if (! $user || ! $user->hasRole(RoleName::Owner->value)) {
            return;
        }

        $next = ! (bool) session('owner_view_mode', false);
        session(['owner_view_mode' => $next]);
        $this->isViewMode = $next;

        Notification::make()
            ->title($next ? 'View-Only Mode Enabled' : 'Full Edit Mode Restored')
            ->body($next
                ? 'Create, edit, and delete actions are hidden so you can browse safely.'
                : 'You can now create, edit, and manage records again.')
            ->status($next ? 'warning' : 'success')
            ->duration(3500)
            ->send();

        $target = request()->header('Referer') ?: url('/admin');
        $this->redirect($target, navigate: false);
    }

    public function render(): View
    {
        $user = Auth::user();
        $isOwner = (bool) ($user && $user->hasRole(RoleName::Owner->value));

        return view('livewire.owner-view-mode-toggle', [
            'isOwner' => $isOwner,
        ]);
    }
}
