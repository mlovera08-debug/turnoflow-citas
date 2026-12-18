<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Horarios Laborales y Bloqueos</h1>
            <p class="text-sm text-slate-600">Configura la disponibilidad semanal y ausencias puntuales de cada especialista.</p>
        </div>

        @if ($specialistsList->isNotEmpty())
            <select wire:model.live="selectedSpecialistId" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium outline-none focus:border-teal-600">
                @foreach ($specialistsList as $specialist)
                    <option value="{{ $specialist->id }}">{{ $specialist->name }} ({{ $specialist->specialty }})</option>
                @endforeach
            </select>
        @endif
    </div>

    @if ($flashMessage)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ $flashMessage }}</div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">{{ $errorMessage }}</div>
    @endif

    @if ($selectedSpecialistId)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Horario semanal --}}
            <form wire:submit="saveSchedule" class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Horario semanal habitual</h2>

                <div class="space-y-3">
                    @foreach ($days as $day)
                        <div wire:key="day-{{ $day->value }}" class="grid grid-cols-1 sm:grid-cols-12 items-center gap-2 p-3 rounded-xl border border-slate-200 bg-slate-50/50">
                            <label class="sm:col-span-3 flex items-center gap-2 text-sm font-semibold text-slate-800">
                                <input type="checkbox" wire:model="weeklyForm.{{ $day->value }}.is_active" class="rounded border-slate-300 text-teal-600">
                                <span>{{ $day->label() }}</span>
                            </label>

                            <div class="sm:col-span-4 flex items-center gap-1.5 text-xs">
                                <span class="text-slate-500">Jornada:</span>
                                <input type="time" wire:model="weeklyForm.{{ $day->value }}.start_time" class="rounded border border-slate-300 px-2 py-1 bg-white">
                                <span>-</span>
                                <input type="time" wire:model="weeklyForm.{{ $day->value }}.end_time" class="rounded border border-slate-300 px-2 py-1 bg-white">
                            </div>

                            <div class="sm:col-span-5 flex items-center gap-1.5 text-xs">
                                <span class="text-slate-500">Descanso:</span>
                                <input type="time" wire:model="weeklyForm.{{ $day->value }}.break_start" class="rounded border border-slate-300 px-2 py-1 bg-white">
                                <span>-</span>
                                <input type="time" wire:model="weeklyForm.{{ $day->value }}.break_end" class="rounded border border-slate-300 px-2 py-1 bg-white">
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition cursor-pointer">
                    Guardar horario semanal
                </button>
            </form>

            {{-- Bloqueos / Time Off --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 h-fit">
                <h2 class="text-lg font-bold text-slate-900">Bloqueos y ausencias</h2>

                <form wire:submit="addTimeOff" class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Desde</label>
                        <input type="datetime-local" wire:model="timeOffStart" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('timeOffStart') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Hasta</label>
                        <input type="datetime-local" wire:model="timeOffEnd" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('timeOffEnd') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Motivo (opcional)</label>
                        <input type="text" wire:model="timeOffReason" placeholder="Ej. Capacitación / Feriado" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <button type="submit" class="w-full py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition cursor-pointer">
                        Agregar bloqueo
                    </button>
                </form>

                <div class="pt-4 border-t border-slate-100 space-y-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bloqueos registrados</h3>
                    @forelse ($timeOffsList as $timeOff)
                        <div wire:key="to-{{ $timeOff->id }}" class="flex items-start justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <div>
                                <p class="font-semibold text-slate-800">
                                    {{ $timeOff->starts_at->format('d/m/Y H:i') }} &rarr; {{ $timeOff->ends_at->format('d/m/Y H:i') }}
                                </p>
                                @if ($timeOff->reason)
                                    <p class="text-slate-500 mt-0.5">{{ $timeOff->reason }}</p>
                                @endif
                            </div>
                            <button type="button" wire:click="deleteTimeOff({{ $timeOff->id }})" class="text-rose-600 font-semibold hover:underline cursor-pointer">Quitar</button>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Sin bloqueos activos.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
