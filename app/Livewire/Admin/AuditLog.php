<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.admin')]
#[Title('Audit Log')]
class AuditLog extends Component
{
    use WithPagination;

    public function mount(): void
    {
        abort_unless(auth()->user()->can('audit.view'), 403);
    }

    public function render(): View
    {
        return view('livewire.admin.audit-log', [
            'activities' => Activity::with('causer', 'subject')->latest()->paginate(20),
        ]);
    }
}
