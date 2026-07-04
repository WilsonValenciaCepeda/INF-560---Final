@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-6">
            <!-- Encabezado -->
            <div class="flex items-center gap-4 mb-6">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-[#e83a7a] to-[#e63946] flex items-center justify-center text-white text-3xl font-bold shadow-sm shadow-rose-200 flex-shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Mi Perfil</h1>
                    <p class="text-sm text-gray-500">Gestiona tu información personal</p>
                </div>
            </div>

            <!-- Información del usuario -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nombre</label>
                    <p class="text-base text-gray-800 bg-gray-50 rounded-lg px-4 py-2.5 border border-gray-200">
                        {{ Auth::user()->name }}
                    </p>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Correo Electrónico</label>
                    <p class="text-base text-gray-800 bg-gray-50 rounded-lg px-4 py-2.5 border border-gray-200">
                        {{ Auth::user()->email }}
                    </p>
                </div>

                <!-- Rol -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Rol</label>
                    <p class="text-base text-gray-800 bg-gray-50 rounded-lg px-4 py-2.5 border border-gray-200">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if(Auth::user()->hasRole('admin')) bg-[#fce4ec] text-[#e83a7a] border border-[#f8bbd0]
                            @elseif(Auth::user()->hasRole('lider')) bg-[#e3f2fd] text-[#1a73e8] border border-[#bbdefb]
                            @elseif(Auth::user()->hasRole('colaborador')) bg-[#e8f5e9] text-[#2e7d32] border border-[#c8e6c9]
                            @else bg-gray-100 text-gray-600 border border-gray-300 @endif">
                            {{ ucfirst(Auth::user()->roles->first()->name ?? 'Sin rol') }}
                        </span>
                    </p>
                </div>

                <!-- Fecha de registro -->
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Miembro desde</label>
                    <p class="text-base text-gray-800 bg-gray-50 rounded-lg px-4 py-2.5 border border-gray-200">
                        {{ Auth::user()->created_at->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <!-- Estadísticas del usuario -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Estadísticas</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200">
                        <p class="text-2xl font-bold text-[#e83a7a]">{{ App\Models\Project::whereHas('members', function($q) { $q->where('user_id', auth()->id()); })->orWhere('owner_id', auth()->id())->count() }}</p>
                        <p class="text-sm text-gray-500 font-medium">Proyectos</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200">
                        <p class="text-2xl font-bold text-[#e83a7a]">{{ App\Models\Task::where('assignee_id', auth()->id())->count() }}</p>
                        <p class="text-sm text-gray-500 font-medium">Tareas Asignadas</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-200">
                        <p class="text-2xl font-bold text-[#e83a7a]">{{ App\Models\Comment::where('user_id', auth()->id())->count() }}</p>
                        <p class="text-sm text-gray-500 font-medium">Comentarios</p>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-3">
                <a href="{{ route('dashboard') }}" class="btn-outline text-sm flex items-center gap-1.5 px-4 py-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Volver al Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-gradient-to-r from-[#e63946] to-[#c62828] hover:from-[#ef5350] hover:to-[#d32f2f] text-white font-medium px-4 py-2 rounded-xl transition-all duration-300 shadow-sm shadow-red-200 hover:shadow-red-300 flex items-center gap-1.5 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection