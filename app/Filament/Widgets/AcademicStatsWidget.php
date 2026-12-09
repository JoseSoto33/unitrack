<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\Subject;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class AcademicStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $userId = Filament::auth()->id();

        $subjects = Subject::query()->whereHas('period', fn (Builder $query) => $query->where('user_id', $userId));
        $pending = Activity::query()->where('user_id', $userId)->whereNull('delivered_at')->where('due_at', '>=', now());
        $overdue = Activity::query()->where('user_id', $userId)->whereNull('delivered_at')->where('due_at', '<', now());

        return [
            Stat::make('Materias', (clone $subjects)->count())
                ->description('propias')
                ->chart($this->monthlyCounts(clone $subjects, 'created_at'))
                ->color('success'),
            Stat::make('Pendientes', (clone $pending)->count())
                ->description('por entregar')
                ->chart($this->monthlyCounts(clone $pending, 'due_at'))
                ->color('success'),
            Stat::make('Vencidas', (clone $overdue)->count())
                ->description('sin entregar')
                ->chart($this->monthlyCounts(clone $overdue, 'due_at'))
                ->color('success'),
        ];
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @return list<float>
     */
    private function monthlyCounts(Builder $query, string $column): array
    {
        $counts = [];

        foreach (range(5, 0) as $offset) {
            $start = now()->subMonthsNoOverflow($offset)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $counts[] = (float) (clone $query)->whereBetween($column, [$start, $end])->count();
        }

        return $counts;
    }
}
