@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <!-- ========================================== -->
        <!-- ENCABEZADO CON BIENVENIDA Y ACCIÓN RÁPIDA -->
        <!-- ========================================== -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#1a1215]">
                    👋 Hola, <span class="text-gradient">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-[#7a5a6a] text-sm mt-1">
                    {{ now()->format('l, d \d\e F \d\e Y') }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-block px-3 py-1.5 bg-[#fce4ec] rounded-full text-xs text-[#e83a7a] font-medium border border-[#f8bbd0]">
                    {{ ucfirst(auth()->user()->roles->first()->name ?? 'Usuario') }}
                </span>
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="btn-primary text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Nuevo Proyecto
                    </a>
                @endcan
            </div>
        </div>

        <!-- ========================================== -->
        <!-- ESTADÍSTICAS EN TARJETAS CON ICONOS -->
        <!-- ========================================== -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="stat-card fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#7a5a6a] font-medium">Proyectos</p>
                        <p class="text-2xl font-bold text-[#1a1215] mt-1">{{ App\Models\Project::whereHas('members', function($q) { $q->where('user_id', auth()->id()); })->orWhere('owner_id', auth()->id())->count() }}</p>
                    </div>
                    <div class="w-11 h-11 bg-[#fce4ec] rounded-xl flex items-center justify-center border border-[#f8bbd0]">
                        <svg class="w-5 h-5 text-[#e83a7a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#7a5a6a] font-medium">Pendientes</p>
                        <p class="text-2xl font-bold text-[#1a1215] mt-1">{{ App\Models\Task::where('assignee_id', auth()->id())->where('status', 'pendiente')->count() }}</p>
                    </div>
                    <div class="w-11 h-11 bg-[#ffebee] rounded-xl flex items-center justify-center border border-[#ffcdd2]">
                        <svg class="w-5 h-5 text-[#e63946]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#7a5a6a] font-medium">En Progreso</p>
                        <p class="text-2xl font-bold text-[#1a1215] mt-1">{{ App\Models\Task::where('assignee_id', auth()->id())->where('status', 'en_progreso')->count() }}</p>
                    </div>
                    <div class="w-11 h-11 bg-[#fce4ec] rounded-xl flex items-center justify-center border border-[#f8bbd0]">
                        <svg class="w-5 h-5 text-[#e83a7a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                </div>
            </div>

            <div class="stat-card fade-in" style="animation-delay: 0.4s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#7a5a6a] font-medium">Completadas</p>
                        <p class="text-2xl font-bold text-[#1a1215] mt-1">{{ App\Models\Task::where('assignee_id', auth()->id())->where('status', 'completada')->count() }}</p>
                    </div>
                    <div class="w-11 h-11 bg-[#fce4ec] rounded-xl flex items-center justify-center border border-[#f8bbd0]">
                        <svg class="w-5 h-5 text-[#e83a7a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- SECCIÓN DE ACCESOS RÁPIDOS Y PROYECTOS RECIENTES -->
        <!-- ========================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- ACCESOS RÁPIDOS (COLUMNA IZQUIERDA) -->
            <div class="lg:col-span-1 space-y-4">
                <h2 class="text-sm font-semibold text-[#7a5a6a] uppercase tracking-wider">Accesos Rápidos</h2>
                
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="card p-4 flex items-center gap-4 hover:border-[#e83a7a] group transition-all">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#e83a7a] to-[#e63946] rounded-xl flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform shadow-sm shadow-rose-200">
                            ➕
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1a1215] text-sm">Crear Proyecto</h4>
                            <p class="text-xs text-[#7a5a6a]">Inicia un nuevo proyecto</p>
                        </div>
                    </a>
                @endcan

                <a href="{{ route('projects.index') }}" class="card p-4 flex items-center gap-4 hover:border-[#e83a7a] group transition-all">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#e83a7a] to-[#e63946] rounded-xl flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform shadow-sm shadow-rose-200">
                        📊
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#1a1215] text-sm">Ver Proyectos</h4>
                        <p class="text-xs text-[#7a5a6a]">Gestiona tus proyectos</p>
                    </div>
                </a>

                @can('role:admin')
                    <a href="{{ route('admin.users.index') }}" class="card p-4 flex items-center gap-4 hover:border-[#e83a7a] group transition-all">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#e83a7a] to-[#e63946] rounded-xl flex items-center justify-center text-white text-xl group-hover:scale-110 transition-transform shadow-sm shadow-rose-200">
                            👑
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#1a1215] text-sm">Administración</h4>
                            <p class="text-xs text-[#7a5a6a]">Gestiona usuarios y roles</p>
                        </div>
                    </a>
                @endcan
            </div>

            <!-- PROYECTOS RECIENTES (COLUMNA DERECHA) -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-semibold text-[#7a5a6a] uppercase tracking-wider">Proyectos Recientes</h2>
                    <a href="{{ route('projects.index') }}" class="text-xs text-[#e83a7a] hover:text-[#f06292] font-medium transition">Ver todos →</a>
                </div>

                @php
                    $recentProjects = App\Models\Project::whereHas('members', function($q) {
                        $q->where('user_id', auth()->id());
                    })->orWhere('owner_id', auth()->id())->latest()->limit(3)->get();
                @endphp

                @if($recentProjects->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentProjects as $project)
                            <a href="{{ route('projects.show', $project) }}" class="card p-4 flex items-center justify-between hover:border-[#e83a7a] group transition-all">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#fce4ec] flex items-center justify-center text-[#e83a7a] font-bold text-sm">
                                        {{ substr($project->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-[#1a1215] text-sm group-hover:text-[#e83a7a] transition">{{ $project->name }}</h4>
                                        <p class="text-xs text-[#7a5a6a]">{{ $project->tasks->count() }} tareas · {{ $project->members->count() }} miembros</p>
                                    </div>
                                </div>
                                <span class="badge 
                                    @if($project->status == 'activo') badge-active
                                    @elseif($project->status == 'completado') badge-completed
                                    @else badge-archived @endif">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="card p-8 text-center">
                        <p class="text-[#7a5a6a] text-sm">No tienes proyectos aún.</p>
                        @can('create', App\Models\Project::class)
                            <a href="{{ route('projects.create') }}" class="text-[#e83a7a] hover:text-[#f06292] text-sm font-medium transition">Crear tu primer proyecto →</a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection