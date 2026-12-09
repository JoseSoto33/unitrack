<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mis períodos</h1>
        <p class="text-sm text-gray-500">Registra los períodos académicos que cursas en cada carrera.</p>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
    @endif

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm {{ $this->editingPeriodId !== null ? 'border-lime-300' : '' }}">
        <h2 class="text-lg font-semibold text-gray-900">{{ $this->editingPeriodId !== null ? 'Editar período' : 'Nuevo período' }}</h2>
        <form wire:submit="save" class="mt-4 flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex flex-col gap-1">
                    <label for="career_id" class="text-sm font-medium text-gray-700">Carrera</label>
                    <select id="career_id" wire:model="career_id" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona una carrera</option>
                        @foreach ($this->enrolledCareers as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('career_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="type" class="text-sm font-medium text-gray-700">Tipo</label>
                    <select id="type" wire:model="type" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona un tipo</option>
                        @foreach (\App\Enums\PeriodType::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('type') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="number" class="text-sm font-medium text-gray-700">Número</label>
                    <input id="number" type="number" min="1" wire:model="number" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('number') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="starts_on" class="text-sm font-medium text-gray-700">Fecha de inicio</label>
                    <input id="starts_on" type="date" wire:model="starts_on" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('starts_on') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="ends_on" class="text-sm font-medium text-gray-700">Fecha de fin</label>
                    <input id="ends_on" type="date" wire:model="ends_on" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('ends_on') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-end gap-2 pb-2">
                    <input id="is_current" type="checkbox" wire:model="is_current" class="h-4 w-4 rounded border-stone-300 accent-lime-600">
                    <label for="is_current" class="text-sm font-medium text-gray-700">Período actual</label>
                </div>
            </div>
            @error('is_current') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                    {{ $this->editingPeriodId !== null ? 'Guardar' : 'Registrar' }}
                </button>
                @if ($this->editingPeriodId !== null)
                    <button type="button" wire:click="cancelEdit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-stone-100">Cancelar</button>
                @endif
            </div>
        </form>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Mis períodos registrados</h2>

        @if ($this->periods->isEmpty())
            <p class="mt-3 text-sm text-gray-500">Aún no has registrado períodos académicos.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->periods as $period)
                    <li wire:key="period-{{ $period->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-900">{{ $period->type->getLabel() }} {{ $period->number }}</span>
                            <span class="text-[12px] text-gray-500">{{ $period->career->title }}@if (($this->careerUniversities[$period->career_id] ?? '') !== '') — {{ $this->careerUniversities[$period->career_id] }}@endif</span>
                            <span class="text-[12px] text-gray-400">
                                {{ $period->starts_on->format('d/m/Y') }} — {{ $period->ends_on->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            @if ($period->is_current)
                                <span class="rounded-md bg-lime-50 px-2 py-1 text-[12px] font-medium text-lime-700">Actual</span>
                            @endif
                            <button type="button" wire:click="edit({{ $period->id }})" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar</button>
                            <button type="button" wire:click="delete({{ $period->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">Eliminar</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>