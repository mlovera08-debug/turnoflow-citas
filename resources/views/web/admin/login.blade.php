@extends('layouts.web')

@section('content')
<section class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900">Acceso Administrativo</h1>
        <p class="mt-1 text-sm text-slate-600">Gestiona citas, servicios, especialistas y horarios.</p>

        @if ($errors->any())
            <div class="mt-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'admin@turnoflow.local') }}" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                <span>Mantener sesión iniciada</span>
            </label>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm transition shadow-sm cursor-pointer">
                Entrar al panel
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-700">Credenciales de demostración (Seeder):</p>
            <p>Correo: <code class="px-1.5 py-0.5 bg-slate-100 rounded">admin@turnoflow.local</code></p>
            <p>Contraseña: <code class="px-1.5 py-0.5 bg-slate-100 rounded">password</code></p>
        </div>
    </div>
</section>
@endsection
