<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mis actividades</h1>
        <p class="text-sm text-gray-500">Registra las actividades y evaluaciones de cada materia.</p>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
    @endif

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm {{ $this->editingActivityId !== null ? 'border-lime-300' : '' }}">
        <h2 class="text-lg font-semibold text-gray-900">{{ $this->editingActivityId !== null ? 'Editar actividad' : 'Nueva actividad' }}</h2>
        <form wire:submit="save" class="mt-4 flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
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
                <div class="flex flex-col gap-1">
                    <label for="title" class="text-sm font-medium text-gray-700">Título</label>
                    <input id="title" type="text" wire:model="title" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('title') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="type" class="text-sm font-medium text-gray-700">Tipo</label>
                    <select id="type" wire:model="type" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona un tipo</option>
                        @foreach (\App\Enums\ActivityType::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="modality" class="text-sm font-medium text-gray-700">Modalidad</label>
                    <select id="modality" wire:model="modality" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona una modalidad</option>
                        @foreach (\App\Enums\ActivityModality::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('modality') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="assigned_on" class="text-sm font-medium text-gray-700">Fecha de asignación</label>
                    <input id="assigned_on" type="date" wire:model="assigned_on" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('assigned_on') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="due_at" class="text-sm font-medium text-gray-700">Fecha límite de entrega</label>
                    <input id="due_at" type="datetime-local" wire:model="due_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('due_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="delivered_at" class="text-sm font-medium text-gray-700">Fecha de entrega</label>
                    <input id="delivered_at" type="datetime-local" wire:model="delivered_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('delivered_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="percentage" class="text-sm font-medium text-gray-700">Porcentaje</label>
                    <input id="percentage" type="number" step="0.01" min="0" max="100" wire:model="percentage" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('percentage') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="grade" class="text-sm font-medium text-gray-700">Nota obtenida</label>
                    <input id="grade" type="number" step="0.01" min="0" wire:model="grade" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('grade') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                    {{ $this->editingActivityId !== null ? 'Guardar' : 'Registrar' }}
                </button>
                @if ($this->editingActivityId !== null)
                    <button type="button" wire:click="cancelEdit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-stone-100">Cancelar</button>
                @endif
            </div>
        </form>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Mis actividades registradas</h2>

        @if ($this->activities->isEmpty())
            <p class="mt-3 text-sm text-gray-500">Aún no has registrado actividades.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->activities as $activity)
                    <li wire:key="activity-{{ $activity->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-900">{{ $activity->title }}</span>
                            <span class="text-[12px] text-gray-500">{{ $activity->subject->name }} · {{ $activity->type->getLabel() }} · {{ $activity->modality->getLabel() }}</span>
                            <span class="text-[12px] text-gray-400">
                                Asignada: {{ $activity->assigned_on->format('d/m/Y') }} · Límite: {{ $activity->due_at->format('d/m/Y h:i A') }} · {{ $activity->delivered_at !== null ? 'Entregada: '.$activity->delivered_at->format('d/m/Y h:i A') : 'Sin entregar' }}
                            </span>
                            <span class="text-[12px] text-gray-400">
                                Peso: {{ $activity->percentage }}% · Valor neto: {{ $activity->net_value }} · {{ $activity->grade !== null ? 'Nota: '.$activity->grade : 'Sin nota' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-md px-2 py-1 text-[12px] font-medium {{ match ($activity->delivery_status) {
                                'Entregada' => 'bg-lime-50 text-lime-700',
                                'Pendiente' => 'bg-amber-50 text-amber-700',
                                default => 'bg-red-50 text-red-700',
                            } }}">
                                {{ $activity->delivery_status }}
                            </span>
                            <button type="button" wire:click="edit({{ $activity->id }})" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar</button>
                            <button type="button" wire:click="delete({{ $activity->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">Eliminar</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>