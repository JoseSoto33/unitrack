<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\Url;

class ListActivities extends ListRecords
{
    protected static string $resource = ActivityResource::class;

    protected string $view = 'filament.resources.activities.pages.list-activities';

    #[Url(as: 'view')]
    public string $tab = 'calendar';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
