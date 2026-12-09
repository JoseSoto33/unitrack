<x-filament-widgets::widget>
    <div class="flex flex-col gap-4">
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
            <div class="h-24 bg-gradient-to-r from-lime-400 to-lime-600"></div>
            <div class="flex flex-col items-center gap-2 px-4 pb-4">
                <div class="-mt-8 flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-lime-600 text-xl font-bold text-white dark:border-gray-900">
                    {{ $this->profile['initials'] }}
                </div>
                <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $this->profile['name'] }}</span>
                <span class="text-[12px] text-gray-500 dark:text-gray-400">{{ $this->profile['email'] }}</span>
                <div class="mt-2 grid w-full grid-cols-3 gap-2 text-center">
                    <div class="flex flex-col">
                        <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $this->profile['periods'] }}</span>
                        <span class="text-[12px] text-gray-500 dark:text-gray-400">Períodos</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $this->profile['subjects'] }}</span>
                        <span class="text-[12px] text-gray-500 dark:text-gray-400">Materias</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $this->profile['activities'] }}</span>
                        <span class="text-[12px] text-gray-500 dark:text-gray-400">Actividades</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-xl bg-lime-900 p-4 text-center shadow-sm dark:bg-lime-950">
            <span class="text-[12px] font-medium uppercase tracking-wide text-lime-300">Promedio general</span>
            <div class="mt-1 text-3xl font-bold text-lime-400">
                {{ $this->profile['average'] ?? '—' }}
            </div>
            <span class="text-[12px] text-lime-200/70">media de tus notas finales registradas (escala 0–100)</span>
        </section>
    </div>
</x-filament-widgets::widget>
