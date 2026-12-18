<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Catálogo de Servicios</h1>
        <p class="text-sm text-slate-600">Define duración, precio y disponibilidad de los servicios ofrecidos.</p>
    </div>

    @if ($flashMessage)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ $flashMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">{{ $errorMessage }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form wire:submit="save" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 h-fit">
            <h2 class="text-lg font-bold text-slate-900">{{ $editingId ? 'Editar servicio' : 'Nuevo servicio' }}</h2>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre *</label>
                <input type="text" wire:model="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
                <textarea wire:model="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600"></textarea>
                @error('description') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Duración (min) *</label>
                    <input type="number" wire:model="durationMinutes" min="10" max="480" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                    @error('durationMinutes') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Precio ($) *</label>
                    <input type="number" step="0.01" wire:model="price" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
                    @error('price') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-slate-700">Color:</label>
                    <input type="color" wire:model="color" class="h-8 w-12 rounded border border-slate-300 cursor-pointer">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" wire:model="isActive" class="rounded border-slate-300 text-teal-600">
                    <span>Activo</span>
                </label>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition cursor-pointer">
                    {{ $editingId ? 'Actualizar' : 'Crear servicio' }}
                </button>
                @if ($editingId)
                    <button type="button" wire:click="resetForm" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-100 cursor-pointer">
                        Cancelar
                    </button>
                @endif
            </div>
        </form>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase">
                    <tr>
                        <th class="px-4 py-3">Servicio</th>
                        <th class="px-4 py-3">Duración</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($servicesList as $service)
                        <tr wire:key="srv-{{ $service->id }}">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full" style="background-color: {{ $service->color }}"></span>
                                    <span class="font-semibold text-slate-900">{{ $service->name }}</span>
                                </div>
                                @if ($service->description)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $service->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $service->duration_minutes }} min</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $service->formattedPrice() }}</td>
                            <td class="px-4 py-3">
                                <button type="button" wire:click="toggleActive({{ $service->id }})"
                                        class="px-2.5 py-0.5 rounded-full text-xs font-semibold cursor-pointer {{ $service->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $service->is_active ? 'Activo' : 'Inactivo' }}
                                </button>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button" wire:click="edit({{ $service->id }})" class="text-teal-700 hover:underline font-medium text-xs cursor-pointer">Editar</button>
                                <button type="button" wire:click="delete({{ $service->id }})" wire:confirm="¿Eliminar este servicio?" class="text-rose-600 hover:underline font-medium text-xs cursor-pointer">Eliminar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
