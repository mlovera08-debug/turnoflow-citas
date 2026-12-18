<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Panel de Administración — TurnoFlow' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 bg-slate-900 text-slate-100 flex-shrink-0">
            <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500 text-slate-950 font-black">T</span>
                    <span>TurnoFlow</span>
                </a>
                <span class="text-[11px] uppercase tracking-wider px-2 py-0.5 rounded bg-slate-800 text-teal-400">Admin</span>
            </div>

            <nav class="p-4 space-y-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Citas y Turnos</span>
                </a>
                <a href="{{ route('admin.services') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.services') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Servicios</span>
                </a>
                <a href="{{ route('admin.specialists') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.specialists') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Especialistas</span>
                </a>
                <a href="{{ route('admin.schedules') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.schedules') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Horarios y Bloqueos</span>
                </a>
            </nav>

            <div class="p-4 mt-auto border-t border-slate-800 space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block w-full text-center px-3 py-2 rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-800 transition">
                    Ir a página de reservas
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-lg bg-rose-600/20 text-rose-300 hover:bg-rose-600/30 transition cursor-pointer">
                        Cerrar sesión ({{ auth()->user()?->name }})
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    @livewireScripts
</body>
</html>
