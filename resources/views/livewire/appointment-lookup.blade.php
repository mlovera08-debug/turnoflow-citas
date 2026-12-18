<div class="space-y-6">
    <form wire:submit="search" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Código de turno</label>
                <input type="text" wire:model="referenceCode" placeholder="TRN-XXXXXX"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm uppercase font-mono focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                @error('referenceCode') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <input type="email" wire:model="clientEmail" placeholder="tu@correo.com"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
                @error('clientEmail') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold transition cursor-pointer">
            Buscar turno
        </button>
    </form>

    @if ($feedbackMessage)
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            {{ $errorMessage }}
        </div>
    @endif

    @if ($searched && ! $appointment)
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
            <p class="font-semibold text-slate-800">No encontramos un turno con esos datos.</p>
            <p class="text-sm text-slate-500 mt-1">Verifica el código de referencia y el correo electrónico utilizado al reservar.</p>
        </div>
    @endif

    @if ($appointment)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs text-slate-500 uppercase tracking-wider">Referencia</span>
                    <h2 class="text-xl font-bold font-mono text-slate-900">{{ $appointment->reference_code }}</h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $appointment->status->badgeClasses() }}">
                    {{ $appointment->status->label() }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-xs text-slate-500 block">Cliente</span>
                    <span class="font-semibold text-slate-900">{{ $appointment->client_name }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Servicio</span>
                    <span class="font-semibold text-slate-900">{{ $appointment->service?->name }} ({{ $appointment->service?->formattedPrice() }})</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Especialista</span>
                    <span class="font-semibold text-slate-900">{{ $appointment->specialist?->name }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Fecha y horario</span>
                    <span class="font-semibold text-slate-900">
                        {{ $appointment->starts_at->format('d/m/Y') }} &bull; {{ $appointment->starts_at->format('H:i') }} - {{ $appointment->ends_at->format('H:i') }}
                    </span>
                </div>
            </div>

            @if ($appointment->cancelled_reason)
                <div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-700">
                    <span class="font-semibold">Motivo de cancelación:</span> {{ $appointment->cancelled_reason }}
                </div>
            @endif

            @if ($appointment->status->canTransitionTo(\App\Modules\Appointments\Enums\AppointmentStatus::Cancelled))
                <div class="pt-4 border-t border-slate-100 space-y-3">
                    <label class="block text-xs font-medium text-slate-600">¿Necesitas cancelar este turno?</label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" wire:model="cancellationReason" placeholder="Motivo opcional de cancelación"
                               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-rose-500">
                        <button type="button"
                                wire:click="cancelAppointment"
                                wire:confirm="¿Seguro que deseas cancelar este turno?"
                                class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition cursor-pointer">
                            Cancelar turno
                        </button>
                    </div>
                </div>
            @endif

            @if ($appointment->notifications->isNotEmpty())
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Historial de notificaciones</h3>
                    <div class="space-y-2">
                        @foreach ($appointment->notifications as $notification)
                            <div class="rounded-lg bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs">
                                <div class="flex items-center justify-between text-slate-500">
                                    <span class="font-semibold text-slate-700">{{ $notification->subject }}</span>
                                    <span>{{ $notification->sent_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <p class="mt-1 text-slate-600">{{ $notification->message }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
