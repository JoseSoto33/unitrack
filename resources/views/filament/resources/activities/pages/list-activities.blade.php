<x-filament-panels::page>
    <div class="flex flex-col gap-4">
        <div class="flex gap-1 rounded-lg border border-gray-200 p-1 dark:border-white/10">
            <button
                wire:click="$set('tab', 'calendar')"
                type="button"
                class="rounded-md px-3 py-1.5 text-sm font-medium {{ $tab === 'calendar' ? 'bg-primary-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5' }}"
            >
                Calendario
            </button>
            <button
                wire:click="$set('tab', 'list')"
                type="button"
                class="rounded-md px-3 py-1.5 text-sm font-medium {{ $tab === 'list' ? 'bg-primary-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5' }}"
            >
                Actividades agregadas
            </button>
        </div>

        @if ($tab === 'list')
            {{ $this->table }}
        @else
            @livewire(\App\Filament\Widgets\ActivityCalendarWidget::class)
        @endif
    </div>
</x-filament-panels::page>
