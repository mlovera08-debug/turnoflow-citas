<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'TurnoFlow — Sistema de Gestión de Citas y Reservas' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-slate-900">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-teal-600 text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
                <span>Turno<span class="text-teal-600">Flow</span></span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    Reservar turno
                </a>
                <a href="{{ route('appointments.lookup') }}"
                   class="px-3 py-2 rounded-lg transition {{ request()->routeIs('appointments.lookup') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    Consultar mi turno
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="px-3.5 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800 transition shadow-sm">
                    Panel Admin
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>TurnoFlow — Sistema Modular de Citas y Turnos (PHP 8.3 &bull; Laravel &bull; Livewire &bull; SOLID)</p>
            <p>Horario calculado en tiempo real sin solapamientos.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
