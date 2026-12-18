<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Especialistas y Profesionales</h1>
        <p class="text-sm text-slate-600">Administra el equipo de atención y los servicios que cada profesional ofrece.</p>
    </div>

    @if ($flashMessage)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ $flashMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">{{ $errorMessage }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form wire:submit="save" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 h-fit">
            <h2 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Editar especialista' : 'Nuevo especialista' }}</h2>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre *</label>
                <input type="text" wire:model="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Especialidad *</label>
                <input type="text" wire:model="specialty" placeholder="Ej. Medicina General / Estilista" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                @error('specialty') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo *</label>
                <input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                <input type="text" wire:model="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Servicios asignados</label>
                <div class="space-y-1.5 max-h-40 overflow-y-auto border border-slate-200 rounded-lg p-3">
                    @foreach ($servicesList as $service)
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" wire:model="selectedServiceIds" value="{{ $service->id }}" class="rounded border-slate-300 text-teal-600">
                            <span>{{ $service->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-slate-700">Color avatar:</label>
                    <input type="color" wire:model="avatarColor" class="h-8 w-12 rounded border border-slate-300 cursor-pointer">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" wire:model="isActive" class="rounded border-slate-300 text-teal-600">
                    <span>Activo</span>
                </label>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition cursor-pointer">
                    {{ $editingId ? 'Actualizar' : 'Crear especialista' }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-100 cursor-pointer">
                        Cancelar
                    </button>
                @endif
            </div>
        </form>

        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 h-fit">
            @foreach ($specialistsList as $specialist)
                <div wire:key="spec-{{ $specialist->id }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full text-white font-bold text-sm flex-shrink-0"
                              style="background-color: {{ $specialist->avatar_color }}">
                            {{ $specialist->initials() }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-bold text-slate-900 truncate">{{ $specialist->name }}</h3>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $specialist->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $specialist->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">{{ $specialist->specialty }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $specialist->email }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($specialist->services as $srv)
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs">{{ $srv->name }}</span>
                        @empty
                            <span class="text-xs text-amber-600">Sin servicios asignados</span>
                        @endforelse
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                        <span class="text-slate-500">{{ $specialist->appointments_count }} citas registradas</span>
                        <div class="space-x-3">
                            <button type="button" wire:click="edit({{ $specialist->id }})" class="text-teal-700 font-semibold hover:underline cursor-pointer">Editar</button>
                            <button type="button" wire:click="delete({{ $specialist->id }})" wire:confirm="¿Eliminar especialista?" class="text-rose-600 font-semibold hover:underline cursor-pointer">Eliminar</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
