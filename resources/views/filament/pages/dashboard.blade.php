<x-filament-panels::page>
    <div class="flex flex-col gap-4">
        @livewire(\App\Filament\Widgets\AcademicStatsWidget::class)

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @livewire(\App\Filament\Widgets\ActivitiesTrendWidget::class)
            </div>
            <div>
                @livewire(\App\Filament\Widgets\DeliveryStatusWidget::class)
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @livewire(\App\Filament\Widgets\RecentActivitiesWidget::class)
            </div>
            <div>
                @livewire(\App\Filament\Widgets\ProfileSummaryWidget::class)
            </div>
        </div>
    </div>
</x-filament-panels::page>
