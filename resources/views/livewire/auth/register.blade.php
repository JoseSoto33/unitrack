<div class="mx-auto max-w-md">
    <div class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-gray-900">Crear cuenta</h1>
        <p class="mt-1 text-sm text-gray-500">Regístrate para gestionar tu trayectoria académica.</p>

        <form wire:submit="register" class="mt-6 flex flex-col gap-4">
            <div class="flex flex-col gap-1">
                <label for="name" class="text-sm font-medium text-gray-700">Nombre</label>
                <input id="name" type="text" wire:model="name" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                @error('name') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-medium text-gray-700">Correo electrónico</label>
                <input id="email" type="email" wire:model="email" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                @error('email') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="password" class="text-sm font-medium text-gray-700">Contraseña</label>
                <input id="password" type="password" wire:model="password" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
                @error('password') <span class="text-[12px] text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="password_confirmation" class="text-sm font-medium text-gray-700">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" class="rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30">
            </div>

            <button type="submit" class="rounded-lg bg-lime-600 px-4 py-2 text-sm font-semibold text-white hover:bg-lime-500">
                Registrarse
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-500">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-medium text-lime-700 hover:text-lime-600">Entrar</a>
        </p>
    </div>
</div>
