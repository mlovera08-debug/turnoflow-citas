@extends('layouts.web')

@section('content')
<section class="bg-gradient-to-br from-teal-700 via-teal-800 to-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-teal-100 text-xs font-semibold tracking-wide uppercase mb-4">
                Disponibilidad en tiempo real
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight">
                Agenda tu cita en línea en menos de un minuto
            </h1>
            <p class="mt-3 text-teal-100 text-base sm:text-lg">
                Elige el servicio, selecciona a tu especialista y reserva el horario disponible que mejor se adapte a tu día.
            </p>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
    @livewire('web.booking-wizard')
</section>
@endsection
