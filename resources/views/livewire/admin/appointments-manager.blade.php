<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Gestión de Citas y Turnos</h1>
        <p class="text-sm text-slate-600">Visualiza, filtra y actualiza el estado de las reservas en tiempo real.</p>
    </div>

    {{-- Métricas --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <span class="text-xs text-slate-500">Total</span>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $counts['total'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-amber-200 p-4">
            <span class="text-xs text-amber-700">Pendientes</span>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $counts['pending'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-emerald-200 p-4">
            <span class="text-xs text-emerald-700">Confirmadas</span>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $counts['confirmed'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-sky-200 p-4">
            <span class="text-xs text-sky-700">Completadas</span>
            <p class="text-2xl font-bold text-sky-700 mt-1">{{ $counts['completed'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-rose-200 p-4">
            <span class="text-xs text-rose-700">Canceladas</span>
            <p class="text-2xl font-bold text-rose-700 mt-1">{{ $counts['cancelled'] ?? 0 }}</p>
        </div>
    </div>

    @if ($flashMessage)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ $flashMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">{{ $errorMessage }}</div>
    @endif

    {{-- Filtros --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar código, cliente o correo..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">

        <select wire:model.live="statusFilter" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}">{{ $status->label() }}</option>
            @endforeach
        </select>

        <select wire:model.live="specialistFilter" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">
            <option value="">Todos los especialistas</option>
            @foreach ($specialistsList as $specialist)
                <option value="{{ $specialist->id }}">{{ $specialist->name }}</option>
            @endforeach
        </select>

        <input type="date" wire:model.live="dateFilter"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-600">

        <button type="button" wire:click="clearFilters"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition cursor-pointer">
            Limpiar filtros
        </button>
    </div>

    {{-- Tabla --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Servicio / Especialista</th>
                        <th class="px-4 py-3">Fecha y Hora</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($appointments as $appointment)
                        <tr wire:key="appt-{{ $appointment->id }}" class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                {{ $appointment->reference_code }}
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $appointment->client_name }}</p>
                                <p class="text-xs text-slate-500">{{ $appointment->client_email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $appointment->service?->name }}</p>
                                <p class="text-xs text-slate-500">{{ $appointment->specialist?->name }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                <p>{{ $appointment->starts_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-slate-500">{{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at->format('H:i') }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $appointment->status->badgeClasses() }}">
                                    {{ $appointment->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @foreach ($appointment->status->allowedTransitions() as $next)
                                    <button type="button"
                                            wire:click="changeStatus({{ $appointment->id }}, '{{ $next->value }}')"
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold border transition cursor-pointer {{ $next === \App\Modules\Appointments\Enums\AppointmentStatus::Cancelled ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-teal-200 text-teal-700 hover:bg-teal-50' }}">
                                        {{ $next->label() }}
                                    </button>
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                No hay citas que coincidan con los filtros actuales.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-100">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
