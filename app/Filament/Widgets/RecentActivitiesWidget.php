<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentActivitiesWidget extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Activity::query()
                ->where('user_id', Filament::auth()->id())
                ->with('subject')
                ->orderByDesc('due_at')
                ->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Título'),
                TextColumn::make('subject.name')
                    ->label('Materia'),
                TextColumn::make('due_at')
                    ->label('Fecha límite')
                    ->dateTime(),
                TextColumn::make('delivery_status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Entregada' => 'success',
                        'Pendiente' => 'warning',
                        default => 'danger',
                    }),
            ]);
    }

    public function getTableHeading(): string
    {
        return 'Actividades recientes';
    }
}
