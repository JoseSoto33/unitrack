<button
    type="button"
    x-data
    x-on:click="$dispatch('theme-changed', $store.theme === 'dark' ? 'light' : 'dark')"
    x-tooltip="{
        content: $store.theme === 'dark' ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro',
        theme: $store.theme,
    }"
    aria-label="Cambiar tema"
    class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5"
>
    <span x-show="$store.theme === 'dark'" x-cloak>
        <x-filament::icon icon="heroicon-o-sun" class="h-5 w-5" />
    </span>
    <span x-show="$store.theme !== 'dark'">
        <x-filament::icon icon="heroicon-o-moon" class="h-5 w-5" />
    </span>
</button>
