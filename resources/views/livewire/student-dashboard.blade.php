<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-500">Resumen de tu trayectoria académica.</p>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <span class="text-[12px] font-medium uppercase tracking-wide text-gray-500">Carreras</span>
            <div class="mt-1 text-2xl font-bold text-lime-700">{{ $this->stats['careers'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <span class="text-[12px] font-medium uppercase tracking-wide text-gray-500">Períodos activos</span>
            <div class="mt-1 text-2xl font-bold text-lime-700">{{ $this->stats['activePeriods'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <span class="text-[12px] font-medium uppercase tracking-wide text-gray-500">Materias</span>
            <div class="mt-1 text-2xl font-bold text-lime-700">{{ $this->stats['subjects'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <span class="text-[12px] font-medium uppercase tracking-wide text-gray-500">Pendientes</span>
            <div class="mt-1 text-2xl font-bold text-amber-600">{{ $this->stats['pending'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
            <span class="text-[12px] font-medium uppercase tracking-wide text-gray-500">Vencidas</span>
            <div class="mt-1 text-2xl font-bold text-red-600">{{ $this->stats['overdue'] }}</div>
        </div>
    </div>

    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Próximas entregas</h2>

        @if ($this->upcoming->isEmpty())
            <p class="mt-3 text-sm text-gray-500">No tienes entregas pendientes. ¡Buen trabajo!</p>
        @else
            <ul class="mt-3 divide-y divide-stone-100">
                @foreach ($this->upcoming as $activity)
                    <li wire:key="upcoming-{{ $activity->id }}" class="flex items-center justify-between gap-4 py-3">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-900">{{ $activity->title }}</span>
                            <span class="text-[12px] text-gray-500">{{ $activity->subject->name }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[12px] text-gray-500">{{ $activity->due_at->format('d/m/Y H:i') }}</span>
                            <span class="rounded-md px-2 py-1 text-[12px] font-medium {{ $activity->due_at->isPast() ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $activity->due_at->isPast() ? 'Vencida' : 'Pendiente' }}
                            </span>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div>
        <a href="{{ route('profile') }}" class="text-sm font-medium text-lime-700 hover:text-lime-600">Editar mi perfil →</a>
    </div>
</div>
