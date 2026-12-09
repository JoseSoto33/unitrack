<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\Period;
use App\Models\Subject;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;

class ProfileSummaryWidget extends Widget
{
    protected string $view = 'filament.widgets.profile-summary-widget';

    /**
     * @return array{name: string, email: string, initials: string, periods: int, subjects: int, activities: int, average: string|null}
     */
    #[Computed]
    public function profile(): array
    {
        $user = Filament::auth()->user();
        $userId = $user->id;

        $average = Subject::query()
            ->whereHas('period', fn (Builder $query) => $query->where('user_id', $userId))
            ->whereNotNull('final_grade')
            ->get()
            ->avg(fn (Subject $subject): float => (float) $subject->final_grade / (float) $subject->max_grade * 100);

        return [
            'name' => $user->name,
            'email' => $user->email,
            'initials' => $user->initials(),
            'periods' => Period::query()->where('user_id', $userId)->count(),
            'subjects' => Subject::query()->whereHas('period', fn (Builder $query) => $query->where('user_id', $userId))->count(),
            'activities' => Activity::query()->where('user_id', $userId)->count(),
            'average' => $average === null ? null : number_format((float) $average, 2),
        ];
    }
}
