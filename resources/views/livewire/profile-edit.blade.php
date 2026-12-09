<div class="mx-auto max-w-2xl">
    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="flex items-center gap-4">
            @if (auth()->user()->avatar)
                <img src="{{ Storage::disk('public')->url(auth()->user()->avatar) }}" alt="Avatar" class="h-16 w-16 rounded-full object-cover">
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-lime-600 text-xl font-bold text-white">
                    {{ auth()->user()->initials() }}
                </div>
            @endif
            <div>
                <h1 class="text-xl font-bold text-gray-900">Mi perfil</h1>
                <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
            </div>
        </div>

        @if (session('status'))
            <p class="mt-4 rounded-lg bg-lime-50 px-3 py-2 text-sm text-lime-800">{{ session('status') }}</p>
        @endif

        <form wire:submit="save" class="mt-6 flex flex-col gap-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1">
                    <label for="name" class="text-sm font-medium text-gray-700">Nombre</label>
                    <input id="name" type="text" wire:model="name" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('name') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="last_name" class="text-sm font-medium text-gray-700">Apellido</label>
                    <input id="last_name" type="text" wire:model="last_name" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('last_name') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1">
                    <label for="national_id" class="text-sm font-medium text-gray-700">Cédula</label>
                    <input id="national_id" type="text" wire:model="national_id" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    @error('national_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex flex-col gap-1">
                    <label for="sex" class="text-sm font-medium text-gray-700">Sexo</label>
                    <select id="sex" wire:model="sex" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                        <option value="">Sin especificar</option>
                        @foreach (\App\Enums\Sex::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->getLabel() }}</option>
                        @endforeach
                    </select>
                    @error('sex') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label for="university_id" class="text-sm font-medium text-gray-700">Universidad</label>
                <select id="university_id" wire:model="university_id" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                    <option value="">Sin universidad</option>
                    @foreach ($this->universities as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                @error('university_id') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="bio" class="text-sm font-medium text-gray-700">Biografía corta</label>
                <textarea id="bio" wire:model="bio" rows="3" maxlength="500" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"></textarea>
                @error('bio') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="avatar" class="text-sm font-medium text-gray-700">Foto de perfil</label>
                <input id="avatar" type="file" wire:model="avatar" accept="image/*" class="text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-lime-600 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white hover:file:bg-lime-500">
                @error('avatar') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
                <div wire:loading wire:target="avatar" class="text-[12px] text-gray-500">Subiendo…</div>
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Vista previa" class="mt-2 h-16 w-16 rounded-full object-cover">
                @endif
            </div>

            <button type="submit" class="self-start rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                Guardar cambios
            </button>
        </form>
    </div>
</div>
