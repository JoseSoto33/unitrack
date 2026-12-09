<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Mis carreras</h1>
        <p class="text-sm text-gray-500">Inscríbete a carreras del catálogo y gestiona su estado.</p>
    </div>

    @if (session('status'))
        <p class="rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
    @endif

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Inscribirme a una carrera</h2>
        <form wire:submit="enroll" class="mt-4 flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex flex-col gap-1">
                    <label for="university_id" class="text-sm font-medium text-gray-700">Universidad</label>
                    <select id="university_id" wire:model.live="university_id" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Selecciona una universidad</option>
                        @foreach ($this->offerUniversities as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('university_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="career_id" class="text-sm font-medium text-gray-700">Carrera</label>
                    <select id="career_id" wire:model="career_id" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">{{ $university_id === '' ? 'Elige primero una universidad' : 'Selecciona una carrera' }}</option>
                        @foreach ($this->availableCareers as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('career_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="started_at" class="text-sm font-medium text-gray-700">Fecha de inicio</label>
                    <input id="started_at" type="date" wire:model="started_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('started_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
            <button type="submit" class="self-start rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                Inscribirme
            </button>
        </form>
    </div>

    @if ($this->editingCareerId !== null)
        <div class="rounded-xl border border-lime-300 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">Editar inscripción</h2>
            <form wire:submit="update" class="mt-4 flex flex-col gap-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="flex flex-col gap-1">
                        <label for="status" class="text-sm font-medium text-gray-700">Estado</label>
                        <select id="status" wire:model="status" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                            @foreach (\App\Enums\CareerStatus::cases() as $case)
                                <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                            @endforeach
                        </select>
                        @error('status') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="edit_started_at" class="text-sm font-medium text-gray-700">Fecha de inicio</label>
                        <input id="edit_started_at" type="date" wire:model="edit_started_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        @error('edit_started_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="edit_finished_at" class="text-sm font-medium text-gray-700">Fecha de fin</label>
                        <input id="edit_finished_at" type="date" wire:model="edit_finished_at" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        @error('edit_finished_at') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">Guardar</button>
                    <button type="button" wire:click="cancelEdit" class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-stone-100">Cancelar</button>
                </div>
            </form>
        </div>
    @endif

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Mis inscripciones</h2>

        @if ($this->enrollments->isEmpty())
            <p class="mt-3 text-sm text-gray-500">Aún no estás inscrito en ninguna carrera.</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->enrollments as $career)
                    <li wire:key="enrollment-{{ $career->id }}" class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-900">{{ $career->title }}</span>
                            <span class="text-[12px] text-gray-500">{{ $career->universities->firstWhere('id', $career->pivot->university_id)?->name ?? '—' }}</span>
                            <span class="text-[12px] text-gray-400">
                                {{ $career->pivot->started_at ? \Illuminate\Support\Carbon::parse($career->pivot->started_at)->format('d/m/Y') : 'Sin fecha de inicio' }}
                                —
                                {{ $career->pivot->finished_at ? \Illuminate\Support\Carbon::parse($career->pivot->finished_at)->format('d/m/Y') : 'Sin fecha de fin' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="rounded-md px-2 py-1 text-[12px] font-medium {{ match ($career->pivot->status) {
                                'in_progress' => 'bg-lime-50 text-lime-700',
                                'graduated' => 'bg-sky-50 text-sky-700',
                                'paused' => 'bg-amber-50 text-amber-700',
                                default => 'bg-stone-100 text-gray-600',
                            } }}">
                                {{ \App\Enums\CareerStatus::from($career->pivot->status)->getLabel() }}
                            </span>
                            <button type="button" wire:click="edit({{ $career->id }})" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar</button>
                            <button type="button" wire:click="withdraw({{ $career->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">Eliminar</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
