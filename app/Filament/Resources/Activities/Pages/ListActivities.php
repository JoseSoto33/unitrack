<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected string $view = 'filament.resources.activities.pages.list-activities';

    public string $tab = 'calendar';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
