<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mis horarios</h1>
        <p class="text-sm text-gray-500">Organiza los días y rangos de clase de cada materia.</p>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
    @endif

    <div class="flex gap-2">
        <button type="button" wire:click="$set('tab', 'grid')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $tab === 'grid' ? 'bg-lime-600 text-white' : 'border border-stone-300 bg-white text-gray-700 hover:bg-stone-100' }}">
            Cuadro de horario
        </button>
        <button type="button" wire:click="$set('tab', 'list')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $tab === 'list' ? 'bg-lime-600 text-white' : 'border border-stone-300 bg-white text-gray-700 hover:bg-stone-100' }}">
            Horarios agregados
        </button>
    </div>

    @if ($tab === 'grid')
        @livewire('schedule-grid')
    @else
        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm {{ $this->editingScheduleId !== null ? 'border-lime-300' : '' }}">
            <h2 class="text-lg font-semibold text-gray-900">{{ $this->editingScheduleId !== null ? 'Editar horario' : 'Nuevo horario' }}</h2>
            <form wire:submit="save" class="mt-4 flex flex-col gap-4">
                <div class="flex flex-col gap-1">
                    <label for="subject_id" class="text-sm font-medium text-gray-700">Materia</label>
                    <select id="subject_id" wire:model="subject_id" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona una materia</option>
                        @foreach ($this->ownSubjects as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('subject_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-4">
                    <span class="text-sm font-medium text-gray-700">Días de clase</span>
                    @error('classDays') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                    @foreach ($classDays as $dayIndex => $day)
                        <div wire:key="day-{{ $dayIndex }}" class="flex flex-col gap-3 rounded-lg border border-stone-200 p-4">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="flex flex-col gap-1">
                                    <label for="day-{{ $dayIndex }}" class="text-sm font-medium text-gray-700">Día</label>
                                    <select id="day-{{ $dayIndex }}" wire:model="classDays.{{ $dayIndex }}.day_of_week" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                                        <option value="">Selecciona un día</option>
                                        @foreach (\App\Enums\DayOfWeek::cases() as $case)
                                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                                        @endforeach
                                    </select>
                                    @error('classDays.'.$dayIndex.'.day_of_week') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="modality-{{ $dayIndex }}" class="text-sm font-medium text-gray-700">Modalidad</label>
                                    <select id="modality-{{ $dayIndex }}" wire:model="classDays.{{ $dayIndex }}.modality" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                                        <option value="">Selecciona una modalidad</option>
                                        <option value="in_person">Presencial</option>
                                        <option value="online">Online</option>
                                    </select>
                                    @error('classDays.'.$dayIndex.'.modality') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-gray-700">Rangos de hora</span>
                                @error('classDays.'.$dayIndex.'.timeRanges') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                                @foreach ($day['timeRanges'] as $rangeIndex => $range)
                                    <div wire:key="range-{{ $dayIndex }}-{{ $rangeIndex }}" class="flex flex-wrap items-end gap-3">
                                        <div class="flex flex-col gap-1">
                                            <label for="starts-{{ $dayIndex }}-{{ $rangeIndex }}" class="text-[12px] font-medium text-gray-500">Inicio</label>
                                            <select id="starts-{{ $dayIndex }}-{{ $rangeIndex }}" wire:model="classDays.{{ $dayIndex }}.timeRanges.{{ $rangeIndex }}.starts_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                                                <option value="">Inicio</option>
                                                @foreach (\App\Support\TimeSlots::options() as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('classDays.'.$dayIndex.'.timeRanges.'.$rangeIndex.'.starts_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <label for="ends-{{ $dayIndex }}-{{ $rangeIndex }}" class="text-[12px] font-medium text-gray-500">Fin</label>
                                            <select id="ends-{{ $dayIndex }}-{{ $rangeIndex }}" wire:model="classDays.{{ $dayIndex }}.timeRanges.{{ $rangeIndex }}.ends_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                                                <option value="">Fin</option>
                                                @foreach (\App\Support\TimeSlots::options() as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('classDays.'.$dayIndex.'.timeRanges.'.$rangeIndex.'.ends_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                                        </div>
                                        <button type="button" wire:click="removeTimeRange({{ $dayIndex }}, {{ $rangeIndex }})" class="pb-2 text-sm font-medium text-red-600 hover:text-red-500">Quitar rango</button>
                                    </div>
                                @endforeach
                                <button type="button" wire:click="addTimeRange({{ $dayIndex }})" class="self-start text-sm font-medium text-lime-700 hover:text-lime-600">Añadir rango</button>
                            </div>

                            <button type="button" wire:click="removeClassDay({{ $dayIndex }})" class="self-start text-sm font-medium text-red-600 hover:text-red-500">Quitar día</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addClassDay" class="self-start text-sm font-medium text-lime-700 hover:text-lime-600">Añadir día</button>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                        {{ $this->editingScheduleId !== null ? 'Guardar' : 'Registrar' }}
                    </button>
                    @if ($this->editingScheduleId !== null)
                        <button type="button" wire:click="cancelEdit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-stone-100">Cancelar</button>
                    @endif
                </div>
            </form>
        </div>

        <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Mis horarios registrados</h2>

            @if ($this->schedules->isEmpty())
                <p class="mt-3 text-sm text-gray-500">Aún no has registrado horarios.</p>
            @else
                <ul class="mt-3 divide-y divide-stone-100">
                    @foreach ($this->schedules as $schedule)
                        <li wire:key="schedule-{{ $schedule->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-gray-900">{{ $schedule->subject->name }}</span>
                                <span class="text-[12px] text-gray-500">{{ $schedule->subject->period->career->title }} — {{ $schedule->subject->period->type->getLabel() }} {{ $schedule->subject->period->number }}</span>
                                @foreach ($schedule->classDays as $classDay)
                                    <span class="text-[12px] text-gray-400">
                                        {{ $classDay->day_of_week->getLabel() }} ({{ $classDay->effective_modality->getLabel() }}):
                                        @foreach ($classDay->timeRanges as $range)
                                            {{ \Illuminate\Support\Carbon::parse($range->starts_at)->format('h:i A') }}–{{ \Illuminate\Support\Carbon::parse($range->ends_at)->format('h:i A') }}@if (! $loop->last), @endif
                                        @endforeach
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" wire:click="edit({{ $schedule->id }})" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar</button>
                                <button type="button" wire:click="delete({{ $schedule->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">Eliminar</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</div>