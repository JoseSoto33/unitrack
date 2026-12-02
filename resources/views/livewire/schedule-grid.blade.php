<div wire:poll.5s class="flex flex-col gap-4">
    <div class="flex flex-wrap items-end gap-4">
        <div class="flex flex-col gap-1">
            <label for="gridPeriodId" class="text-sm font-medium text-gray-700 dark:text-gray-200">Período</label>
            <select id="gridPeriodId" wire:model.live="periodId" class="max-w-sm rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30 dark:border-white/10 dark:bg-gray-900 dark:text-gray-200">
                @foreach ($this->periods as $id => $label)
                    <option wire:key="period-{{ $id }}" value="{{ $id }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if ($this->grid['empty'])
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                No hay bloques de horario en este período. Agrega bloques desde «Horarios» para verlos aquí.
            </p>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
            <table class="w-full table-fixed border-collapse text-sm">
                <thead>
                    <tr>
                        <th class="w-24 border border-gray-200 px-3 py-2 text-left font-semibold text-gray-700 dark:border-white/10 dark:text-gray-200">Hora</th>
                        @foreach ($this->grid['days'] as $day)
                            <th wire:key="day-{{ $day }}" class="border border-gray-200 px-3 py-2 text-left font-semibold text-gray-700 dark:border-white/10 dark:text-gray-200">
                                {{ \App\Enums\DayOfWeek::from($day)->getLabel() }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->grid['slots'] as $slot)
                        <tr wire:key="slot-{{ $slot }}">
                            <td class="h-10 border border-gray-200 px-3 py-1 align-top text-xs font-medium text-gray-500 dark:border-white/10 dark:text-gray-400">{{ $slot }}</td>
                            @foreach ($this->grid['days'] as $day)
                                @php($cell = $this->grid['cells'][$day][$slot] ?? null)
                                @if ($cell === 'covered')
                                    {{-- celda cubierta por el rowspan de un bloque anterior --}}
                                @elseif (is_array($cell))
                                    <td wire:key="cell-{{ $day }}-{{ $slot }}" rowspan="{{ $cell['span'] }}" class="border border-gray-200 bg-amber-50 px-2 py-1 align-top dark:border-white/10 dark:bg-amber-500/10">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $cell['subject'] }}</span>
                                            <span class="text-[12px] text-gray-500 dark:text-gray-400">{{ $cell['from'] }}–{{ $cell['to'] }}</span>
                                            <span class="text-[12px] font-medium text-amber-700 dark:text-amber-300">{{ $cell['modality'] }}</span>
                                        </div>
                                    </td>
                                @else
                                    <td wire:key="cell-{{ $day }}-{{ $slot }}" class="h-10 border border-gray-200 dark:border-white/10"></td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
