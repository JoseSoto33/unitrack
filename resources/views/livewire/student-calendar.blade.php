<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mi calendario</h1>
        <p class="text-sm text-gray-500">Consulta tus actividades entregadas y pendientes por mes y por día.</p>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="flex flex-col gap-1">
                <label for="subject_id" class="text-sm font-medium text-gray-700">Materia</label>
                <select id="subject_id" wire:model.live="subject_id" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    <option value="">Todas las materias</option>
                    @foreach ($this->ownSubjects as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1">
                <label for="type" class="text-sm font-medium text-gray-700">Tipo</label>
                <select id="type" wire:model.live="type" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    <option value="">Todos los tipos</option>
                    @foreach (\App\Enums\ActivityType::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1">
                <label for="status" class="text-sm font-medium text-gray-700">Estado de entrega</label>
                <select id="status" wire:model.live="status" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    <option value="">Todos</option>
                    <option value="delivered">Entregada</option>
                    <option value="pending">Pendiente</option>
                    <option value="overdue">Vencida</option>
                </select>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <button type="button" wire:click="previousMonth" aria-label="Mes anterior" class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-stone-100">‹</button>
                <span class="min-w-40 text-center text-sm font-semibold text-gray-900">{{ $this->monthLabel }}</span>
                <button type="button" wire:click="nextMonth" aria-label="Mes siguiente" class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-stone-100">›</button>
            </div>
            <button type="button" wire:click="goToday" class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-stone-100">Hoy</button>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-1">
            @foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $weekday)
                <div class="px-1 py-2 text-center text-[12px] font-semibold text-gray-500">{{ $weekday }}</div>
            @endforeach

            @foreach ($this->weeks as $week)
                @foreach ($week as $cell)
                    <div
                        wire:key="cell-{{ $cell['date'] }}"
                        wire:click="selectDay('{{ $cell['date'] }}')"
                        class="flex min-h-24 cursor-pointer flex-col gap-1 rounded-lg border p-1.5 {{ $cell['date'] === $selectedDate ? 'border-lime-500 ring-1 ring-lime-500/30' : 'border-stone-200' }} {{ $cell['inMonth'] ? 'bg-white' : 'bg-stone-50' }}"
                    >
                        <span class="text-[12px] font-medium {{ $cell['inMonth'] ? ($cell['date'] === now()->format('Y-m-d') ? 'text-lime-700' : 'text-gray-700') : 'text-gray-300' }}">{{ $cell['day'] }}</span>
                        @foreach (array_slice($cell['activities'], 0, 3) as $activity)
                            <button
                                type="button"
                                wire:key="chip-{{ $activity->id }}"
                                wire:click.stop="selectActivity({{ $activity->id }})"
                                class="w-full truncate rounded px-1 py-0.5 text-left text-[11px] font-medium text-white"
                                style="background-color: {{ \App\Models\Activity::TYPE_COLORS[$activity->type->value] }}"
                            >{{ $activity->title }}</button>
                        @endforeach
                        @if (count($cell['activities']) > 3)
                            <span class="text-[11px] text-gray-500">+{{ count($cell['activities']) - 3 }} más</span>
                        @endif
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">
            Actividades del {{ $selectedDate !== null ? \Illuminate\Support\Carbon::parse($selectedDate)->format('d/m/Y') : '—' }}
        </h2>

        @if ($this->dayActivities === [])
            <p class="mt-3 text-sm text-gray-500">No hay actividades con entrega en esta fecha.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->dayActivities as $activity)
                    <li wire:key="day-activity-{{ $activity->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <button type="button" wire:click="selectActivity({{ $activity->id }})" class="flex flex-col text-left">
                            <span class="text-sm font-semibold text-gray-900">{{ $activity->title }}</span>
                            <span class="text-[12px] text-gray-500">{{ $activity->subject->name }} · {{ $activity->type->getLabel() }} · {{ $activity->due_at->format('h:i A') }}</span>
                        </button>
                        <span class="self-start rounded-md px-2 py-1 text-[12px] font-medium sm:self-center {{ match ($activity->delivery_status) {
                            'Entregada' => 'bg-lime-50 text-lime-700',
                            'Pendiente' => 'bg-amber-50 text-amber-700',
                            default => 'bg-red-50 text-red-700',
                        } }}">
                            {{ $activity->delivery_status }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if ($this->selectedActivity !== null)
        <div class="rounded-xl border border-lime-300 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-gray-900">Detalle de actividad</h2>
                <button type="button" wire:click="closeDetail" class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-stone-100">Cerrar</button>
            </div>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Título</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->title }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Materia</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->subject->name }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Tipo</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->type->getLabel() }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Modalidad</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->modality->getLabel() }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Fecha de asignación</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->assigned_on->format('d/m/Y') }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Fecha límite</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->due_at->format('d/m/Y h:i A') }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Fecha entregado</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->delivered_at?->format('d/m/Y h:i A') ?? 'Sin entregar' }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Estado de entrega</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->delivery_status }}</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Porcentaje</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->percentage }} %</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="text-[12px] font-medium text-gray-500">Nota obtenida</dt>
                    <dd class="text-sm text-gray-900">{{ $this->selectedActivity->grade ?? 'Sin calificar' }}</dd>
                </div>
            </dl>
        </div>
    @endif
</div>