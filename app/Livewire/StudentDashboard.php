<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.student')]
class StudentDashboard extends Component
{
    /**
     * @return array{careers: int, activePeriods: int, subjects: int, pending: int, overdue: int}
     */
    #[Computed]
    public function stats(): array
    {
        $user = Auth::user();

        return [
            'careers' => $user->careers()->count(),
            'activePeriods' => $user->periods()->where('is_current', true)->count(),
            'subjects' => Subject::query()->whereHas('period', fn ($query) => $query->where('user_id', $user->id))->count(),
            'pending' => Activity::query()->where('user_id', $user->id)->whereNull('delivered_at')->where('due_at', '>=', now())->count(),
            'overdue' => Activity::query()->where('user_id', $user->id)->whereNull('delivered_at')->where('due_at', '<', now())->count(),
        ];
    }

    /**
     * @return Collection<int, Activity>
     */
    #[Computed]
    public function upcoming(): Collection
    {
        return Activity::query()
            ->where('user_id', Auth::id())
            ->whereNull('delivered_at')
            ->where('due_at', '>=', now())
            ->with('subject')
            ->orderBy('due_at')
            ->limit(5)
            ->get();
    }

    public function render(): View
    {
        return view('livewire.student-dashboard');
    }
}
