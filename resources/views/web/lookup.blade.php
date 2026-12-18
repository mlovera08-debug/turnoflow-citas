@extends('layouts.web')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Consultar o cancelar mi turno</h1>
        <p class="mt-1 text-slate-600 text-sm sm:text-base">
            Ingresa el código de referencia de tu reserva y tu correo electrónico para verificar su estado.
        </p>
    </div>

    @livewire('web.appointment-lookup', [
        'initialCode' => $initialCode,
        'initialEmail' => $initialEmail,
    ])
</section>
@endsection
