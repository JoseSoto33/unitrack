<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mis materias</h1>
        <p class="text-sm text-gray-500">Registra las materias que cursas en cada período académico.</p>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
    @endif

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm {{ $this->editingSubjectId !== null ? 'border-lime-300' : '' }}">
        <h2 class="text-lg font-semibold text-gray-900">{{ $this->editingSubjectId !== null ? 'Editar materia' : 'Nueva materia' }}</h2>
        <form wire:submit="save" class="mt-4 flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex flex-col gap-1">
                    <label for="period_id" class="text-sm font-medium text-gray-700">Período</label>
                    <select id="period_id" wire:model="period_id" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona un período</option>
                        @foreach ($this->ownPeriods as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('period_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="name" class="text-sm font-medium text-gray-700">Nombre</label>
                    <input id="name" type="text" wire:model="name" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('name') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="professor" class="text-sm font-medium text-gray-700">Profesor</label>
                    <input id="professor" type="text" wire:model="professor" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('professor') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="credits" class="text-sm font-medium text-gray-700">Unidades curriculares</label>
                    <input id="credits" type="number" min="0" max="127" wire:model="credits" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('credits') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="modality" class="text-sm font-medium text-gray-700">Modalidad</label>
                    <select id="modality" wire:model="modality" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona una modalidad</option>
                        @foreach (\App\Enums\SubjectModality::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('modality') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="status" class="text-sm font-medium text-gray-700">Estado</label>
                    <select id="status" wire:model="status" @disabled($this->final_grade !== '') class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30 disabled:bg-stone-100 disabled:text-gray-400">
                        @foreach (\App\Enums\SubjectStatus::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @if ($this->final_grade !== '')
                        <span class="text-[12px] text-gray-400">Con nota final, el estado se calcula automáticamente.</span>
                    @endif
                    @error('status') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="max_grade" class="text-sm font-medium text-gray-700">Escala máxima</label>
                    <input id="max_grade" type="number" step="0.01" min="0.01" wire:model="max_grade" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('max_grade') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="min_passing_grade" class="text-sm font-medium text-gray-700">Nota mínima aprobatoria</label>
                    <input id="min_passing_grade" type="number" step="0.01" min="0" wire:model="min_passing_grade" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('min_passing_grade') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="final_grade" class="text-sm font-medium text-gray-700">Nota final</label>
                    <input id="final_grade" type="number" step="0.01" min="0" wire:model="final_grade" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('final_grade') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                    {{ $this->editingSubjectId !== null ? 'Guardar' : 'Registrar' }}
                </button>
                @if ($this->editingSubjectId !== null)
                    <button type="button" wire:click="cancelEdit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-stone-100">Cancelar</button>
                @endif
            </div>
        </form>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Mis materias registradas</h2>

        @if ($this->subjects->isEmpty())
            <p class="mt-3 text-sm text-gray-500">Aún no has registrado materias.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->subjects as $subject)
                    <li wire:key="subject-{{ $subject->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-900">{{ $subject->name }}</span>
                            <span class="text-[12px] text-gray-500">{{ $subject->period->career->title }} — {{ $subject->period->type->getLabel() }} {{ $subject->period->number }}</span>
                            <span class="text-[12px] text-gray-400">
                                {{ $subject->professor ?? 'Sin profesor' }} · UC: {{ $subject->credits }} · {{ $subject->modality->getLabel() }}
                            </span>
                            <span class="text-[12px] text-gray-400">
                                Escala: {{ $subject->max_grade }} · Mínima: {{ $subject->min_passing_grade }} · {{ $subject->final_grade !== null ? 'Final: '.$subject->final_grade : 'Sin nota final' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-md px-2 py-1 text-[12px] font-medium {{ match ($subject->status) {
                                \App\Enums\SubjectStatus::InProgress => 'bg-lime-50 text-lime-700',
                                \App\Enums\SubjectStatus::Passed => 'bg-sky-50 text-sky-700',
                                \App\Enums\SubjectStatus::Failed => 'bg-red-50 text-red-700',
                                default => 'bg-stone-100 text-gray-600',
                            } }}">
                                {{ $subject->status->getLabel() }}
                            </span>
                            <button type="button" wire:click="edit({{ $subject->id }})" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar</button>
                            <button type="button" wire:click="delete({{ $subject->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">Eliminar</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>