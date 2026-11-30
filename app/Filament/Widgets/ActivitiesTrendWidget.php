<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;

class ActivitiesTrendWidget extends ChartWidget
{
    protected ?string $heading = 'Actividades por mes';

    protected function getData(): array
    {
        $labels = [];
        $counts = [];

        foreach (range(5, 0) as $offset) {
            $start = now()->subMonthsNoOverflow($offset)->startOfMonth();
            $end = $start->copy()->endOfMonth();

            $start->locale('es');
            $labels[] = $start->translatedFormat('M Y');
            $counts[] = Activity::query()
                ->where('user_id', Filament::auth()->id())
                ->whereBetween('due_at', [$start, $end])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Actividades',
                    'data' => $counts,
                    'backgroundColor' => 'rgba(101, 163, 13, 0.2)',
                    'borderColor' => '#65a30d',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
