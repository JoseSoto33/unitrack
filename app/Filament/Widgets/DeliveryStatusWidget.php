<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;

class DeliveryStatusWidget extends ChartWidget
{
    protected ?string $heading = 'Estado de entrega';

    protected function getData(): array
    {
        $userId = Filament::auth()->id();

        $delivered = Activity::query()->where('user_id', $userId)->whereNotNull('delivered_at')->count();
        $pending = Activity::query()->where('user_id', $userId)->whereNull('delivered_at')->where('due_at', '>=', now())->count();
        $overdue = Activity::query()->where('user_id', $userId)->whereNull('delivered_at')->where('due_at', '<', now())->count();

        return [
            'datasets' => [
                [
                    'label' => 'Actividades',
                    'data' => [$delivered, $pending, $overdue],
                    'backgroundColor' => ['#65a30d', '#f59e0b', '#dc2626'],
                ],
            ],
            'labels' => ['Entregadas', 'Pendientes', 'Vencidas'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
