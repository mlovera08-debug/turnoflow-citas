<div>
    @if ($confirmedAppointment)
        <div class="bg-white rounded-2xl shadow-sm border border-emerald-200 p-6 sm:p-10 text-center max-w-2xl mx-auto">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="mt-4 text-2xl font-bold text-slate-900">¡Turno reservado con éxito!</h2>
            <p class="mt-1 text-sm text-slate-600">
                Guarda tu código de referencia para consultar o gestionar tu cita cuando lo necesites.
            </p>

            <div class="mt-6 inline-flex flex-col items-center rounded-xl bg-slate-900 text-white px-6 py-4">
                <span class="text-xs uppercase tracking-widest text-slate-400">Código de turno</span>
                <span class="text-2xl font-mono font-bold tracking-wider mt-1">{{ $confirmedAppointment->reference_code }}</span>
            </div>

            <div class="mt-6 bg-slate-50 rounded-xl border border-slate-200 p-5 text-left grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-xs text-slate-500 block">Servicio</span>
                    <span class="font-semibold text-slate-900">{{ $confirmedAppointment->service?->name }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Especialista</span>
                    <span class="font-semibold text-slate-900">{{ $confirmedAppointment->specialist?->name }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Fecha y hora</span>
                    <span class="font-semibold text-slate-900">
                        {{ $confirmedAppointment->starts_at->format('d/m/Y') }} &bull; {{ $confirmedAppointment->starts_at->format('H:i') }} - {{ $confirmedAppointment->ends_at->format('H:i') }}
                    </span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Estado actual</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $confirmedAppointment->status->badgeClasses() }}">
                        {{ $confirmedAppointment->status->label() }}
                    </span>
                </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
                <a href="{{ route('appointments.lookup', ['code' => $confirmedAppointment->reference_code, 'email' => $confirmedAppointment->client_email]) }}"
                   class="px-5 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition">
                    Ver mi turno
                </a>
                <button type="button" wire:click="resetBooking"
                        class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition cursor-pointer">
                    Reservar otra cita
                </button>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                @if ($errorMessage)
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                        {{ $errorMessage }}
                    </div>
                @endif

                {{-- Paso 1: Servicio --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-white text-xs font-bold">1</span>
                        <h2 class="text-lg font-bold text-slate-900">Elige un servicio</h2>
                    </div>

                    @if ($servicesList->isEmpty())
                        <p class="text-sm text-slate-500">No hay servicios activos en este momento.</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($servicesList as $service)
                                <button type="button"
                                        wire:key="service-{{ $service->id }}"
                                        wire:click="selectService({{ $service->id }})"
                                        class="text-left p-4 rounded-xl border-2 transition cursor-pointer {{ $selectedServiceId === $service->id ? 'border-teal-600 bg-teal-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="font-semibold text-slate-900">{{ $service->name }}</span>
                                        <span class="text-sm font-bold text-teal-700">{{ $service->formattedPrice() }}</span>
                                    </div>
                                    @if ($service->description)
                                        <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $service->description }}</p>
                                    @endif
                                    <div class="mt-3 flex items-center gap-2 text-xs text-slate-600">
                                        <span class="inline-block h-2.5 w-2.5 rounded-full" style="background-color: {{ $service->color }}"></span>
                                        <span>{{ $service->duration_minutes }} minutos</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Paso 2: Especialista --}}
                @if ($selectedServiceId)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-white text-xs font-bold">2</span>
                            <h2 class="text-lg font-bold text-slate-900">Elige un especialista</h2>
                        </div>

                        @if ($specialistsList->isEmpty())
                            <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-3">
                                No hay especialistas disponibles para este servicio todavía.
                            </p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($specialistsList as $specialist)
                                    <button type="button"
                                            wire:key="specialist-{{ $specialist->id }}"
                                            wire:click="selectSpecialist({{ $specialist->id }})"
                                            class="flex items-center gap-3.5 text-left p-4 rounded-xl border-2 transition cursor-pointer {{ $selectedSpecialistId === $specialist->id ? 'border-teal-600 bg-teal-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                                        <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full text-white font-bold text-sm"
                                              style="background-color: {{ $specialist->avatar_color }}">
                                            {{ $specialist->initials() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900 truncate">{{ $specialist->name }}</p>
                                            <p class="text-xs text-slate-500 truncate">{{ $specialist->specialty }}</p>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Paso 3: Fecha y Horario --}}
                @if ($selectedServiceId && $selectedSpecialistId)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-white text-xs font-bold">3</span>
                                <h2 class="text-lg font-bold text-slate-900">Fecha y hora disponible</h2>
                            </div>
                            <input type="date"
                                   wire:model.live="selectedDate"
                                   min="{{ now()->format('Y-m-d') }}"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                        </div>

                        @if (count($availableTimeSlots) === 0)
                            <div class="rounded-xl bg-slate-50 border border-slate-200 p-5 text-center">
                                <p class="text-sm font-medium text-slate-700">No quedan horarios disponibles para esta fecha.</p>
                                <p class="text-xs text-slate-500 mt-1">Prueba seleccionando otro día en el calendario.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2.5">
                                @foreach ($availableTimeSlots as $slot)
                                    @php $iso = $slot->startsAt->toIso8601String(); @endphp
                                    <button type="button"
                                            wire:key="slot-{{ $slot->label }}"
                                            wire:click="selectSlot('{{ $iso }}')"
                                            class="py-2.5 px-3 rounded-lg border text-sm font-semibold transition cursor-pointer {{ $selectedSlot === $iso ? 'bg-teal-600 border-teal-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-700 hover:border-teal-500 hover:text-teal-700' }}">
                                        {{ $slot->label }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Paso 4: Datos del Cliente --}}
                @if ($selectedSlot)
                    <form wire:submit="confirmBooking" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-4">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-teal-600 text-white text-xs font-bold">4</span>
                            <h2 class="text-lg font-bold text-slate-900">Tus datos para confirmar</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre completo *</label>
                                <input type="text" wire:model="clientName" placeholder="Ej. Ana Martínez"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                                @error('clientName') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico *</label>
                                <input type="email" wire:model="clientEmail" placeholder="ana@correo.com"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                                @error('clientEmail') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Teléfono (opcional)</label>
                                <input type="text" wire:model="clientPhone" placeholder="+591 70000000"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                                @error('clientPhone') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Notas o motivo (opcional)</label>
                                <input type="text" wire:model="notes" placeholder="Comentarios adicionales..."
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                                @error('notes') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    wire:loading.attr="disabled"
                                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition shadow-sm cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="confirmBooking">Confirmar reserva de turno</span>
                                <span wire:loading wire:target="confirmBooking">Reservando turno...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Resumen lateral --}}
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-24">
                    <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Resumen de tu turno</h3>

                    <dl class="mt-4 space-y-4 text-sm">
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-slate-400">Servicio</dt>
                            <dd class="mt-0.5 font-medium text-slate-800">
                                {{ $selectedService ? "{$selectedService->name} ({$selectedService->duration_minutes} min)" : 'Sin seleccionar' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs uppercase tracking-wider text-slate-400">Especialista</dt>
                            <dd class="mt-0.5 font-medium text-slate-800">
                                {{ $selectedSpecialist?->name ?? 'Sin seleccionar' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs uppercase tracking-wider text-slate-400">Fecha y horario</dt>
                            <dd class="mt-0.5 font-medium text-slate-800">
                                @if ($selectedSlot)
                                    {{ \Carbon\Carbon::parse($selectedSlot)->format('d/m/Y H:i') }}
                                @elseif ($selectedDate)
                                    {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }} &bull; Hora pendiente
                                @else
                                    Sin seleccionar
                                @endif
                            </dd>
                        </div>

                        @if ($selectedService)
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                <dt class="font-semibold text-slate-700">Total</dt>
                                <dd class="text-lg font-bold text-teal-700">{{ $selectedService->formattedPrice() }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    @endif
</div>
