@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <!-- ========================================== -->
        <!-- HEADER DEL PROYECTO CON ACCIONES -->
        <!-- ========================================== -->
        <div class="card p-6 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-[#e83a7a] to-[#e63946] flex items-center justify-center text-white text-3xl font-bold shadow-sm shadow-rose-200 flex-shrink-0">
                        {{ substr($project->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-3xl font-bold text-[#1a1215]">{{ $project->name }}</h1>
                            <span class="badge text-sm px-3 py-1.5
                                @if($project->status == 'activo') badge-active
                                @elseif($project->status == 'completado') badge-completed
                                @else badge-archived @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-5 mt-2 text-sm text-[#7a5a6a]">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ $project->owner->name }}
                            </span>
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $project->created_at->diffForHumans() }}
                            </span>
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                {{ $project->members->count() }} miembros
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('projects.index') }}" class="btn-outline text-sm flex items-center gap-1.5 px-3 py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Volver
                    </a>
                    @can('editar proyecto')
                        @if($project->owner_id === auth()->id() || auth()->user()->hasRole('admin') || $project->members()->where('user_id', auth()->id())->wherePivot('project_role', 'lider')->exists())
                            <a href="{{ route('projects.edit', $project) }}" class="btn-primary text-sm flex items-center gap-1.5 px-3 py-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Editar
                            </a>
                        @endif
                    @endcan
                    @can('eliminar proyecto')
                        @if(auth()->user()->hasRole('admin') || $project->owner_id === auth()->id())
                            <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger text-sm flex items-center gap-1.5 px-3 py-2" onclick="return confirm('¿Estás seguro de eliminar este proyecto? Esta acción no se puede deshacer.')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Eliminar
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
            @if($project->description)
                <div class="mt-4 p-4 bg-[#faf5f7] rounded-xl border border-[#f0dce4]">
                    <p class="text-[#1a1215] text-sm leading-relaxed">{{ $project->description }}</p>
                </div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- ESTADÍSTICAS DEL PROYECTO -->
        <!-- ========================================== -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-[#f0dce4] p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-[#e83a7a]">{{ $taskStats['total'] ?? 0 }}</p>
                <p class="text-sm text-[#7a5a6a] font-medium">Total Tareas</p>
            </div>
            <div class="bg-white rounded-xl border border-[#f0dce4] p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-[#e83a7a]">{{ $taskStats['pending'] ?? 0 }}</p>
                <p class="text-sm text-[#7a5a6a] font-medium">Pendientes</p>
            </div>
            <div class="bg-white rounded-xl border border-[#f0dce4] p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-[#e83a7a]">{{ $taskStats['in_progress'] ?? 0 }}</p>
                <p class="text-sm text-[#7a5a6a] font-medium">En Progreso</p>
            </div>
            <div class="bg-white rounded-xl border border-[#f0dce4] p-4 text-center shadow-sm">
                <p class="text-2xl font-bold text-[#e83a7a]">{{ $taskStats['completed'] ?? 0 }}</p>
                <p class="text-sm text-[#7a5a6a] font-medium">Completadas</p>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MIEMBROS Y TAREAS EN DOS COLUMNAS -->
        <!-- ========================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- MIEMBROS (COLUMNA IZQUIERDA) -->
            <div class="lg:col-span-1">
                <div class="card p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-[#1a1215] flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-[#7a5a6a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Miembros
                            <span class="text-xs font-normal text-[#7a5a6a]">({{ $project->members->count() }})</span>
                        </h3>
                        @can('manageMembers', $project)
                            <button onclick="toggleMemberForm()" class="btn-success text-xs flex items-center gap-1 py-1 px-3">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Agregar
                            </button>
                        @endcan
                    </div>

                    @can('manageMembers', $project)
                        <div id="memberForm" class="hidden mb-4 p-3 bg-[#faf5f7] rounded-xl border border-[#f0dce4]">
                            <form action="{{ route('projects.members.store', $project) }}" method="POST">
                                @csrf
                                <div class="flex flex-wrap gap-2">
                                    <select name="user_id" class="input-dark text-xs py-1 px-2 flex-1 min-w-[100px]" required>
                                        <option value="">Seleccionar</option>
                                        @foreach($users as $user)
                                            @if(!$project->members->contains($user))
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <select name="project_role" class="input-dark text-xs py-1 px-2">
                                        <option value="colaborador">Colaborador</option>
                                        <option value="lider">Líder</option>
                                        <option value="invitado">Invitado</option>
                                    </select>
                                    <button type="submit" class="btn-primary text-xs py-1 px-3">Agregar</button>
                                    <button type="button" onclick="toggleMemberForm()" class="btn-outline text-xs py-1 px-3">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    @endcan

                    <div class="space-y-2">
                        @foreach($project->members as $member)
                            <div class="flex items-center justify-between p-2 bg-[#faf5f7] rounded-xl hover:bg-[#fce4ec] transition border border-transparent hover:border-[#f8bbd0]">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#e83a7a] to-[#e63946] text-white flex items-center justify-center text-xs font-bold flex-shrink-0">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-[#1a1215] text-sm truncate">{{ $member->name }}</p>
                                        <p class="text-xs text-[#7a5a6a]">
                                            @if($member->id == $project->owner_id)
                                                <span class="text-[#e83a7a] font-medium">⭐ Propietario</span>
                                            @else
                                                {{ ucfirst($member->pivot->project_role) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @can('manageMembers', $project)
                                    @if($member->id != $project->owner_id)
                                        <div class="flex items-center gap-0.5">
                                            <form action="{{ route('projects.members.update-role', [$project, $member]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <select name="project_role" onchange="this.form.submit()" class="text-xs border-0 bg-transparent rounded focus:ring-0 text-[#7a5a6a] hover:text-[#1a1215] cursor-pointer">
                                                    <option value="colaborador" {{ $member->pivot->project_role == 'colaborador' ? 'selected' : '' }}>Colaborador</option>
                                                    <option value="lider" {{ $member->pivot->project_role == 'lider' ? 'selected' : '' }}>Líder</option>
                                                    <option value="invitado" {{ $member->pivot->project_role == 'invitado' ? 'selected' : '' }}>Invitado</option>
                                                </select>
                                            </form>
                                            <form action="{{ route('projects.members.destroy', [$project, $member]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[#e63946] hover:text-[#ef5350] text-xs transition px-1" onclick="return confirm('¿Eliminar miembro?')">
                                                    ✕
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endcan
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TAREAS (COLUMNA DERECHA) -->
            <div class="lg:col-span-2">
                <div class="card p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-[#1a1215] flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-[#7a5a6a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Tareas
                            <span class="text-xs font-normal text-[#7a5a6a]">({{ $project->tasks->count() }})</span>
                        </h3>
                        @can('create', [App\Models\Task::class, $project])
                            <a href="{{ route('projects.tasks.create', $project) }}" class="btn-success text-xs flex items-center gap-1 py-1 px-3">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Nueva Tarea
                            </a>
                        @endcan
                    </div>

                    <!-- ========================================== -->
                    <!-- FILTROS DE TAREAS - ORDENADOS Y ESPACIADOS -->
                    <!-- ========================================== -->
                    <form method="GET" action="{{ route('projects.show', $project) }}" class="mb-4 p-4 bg-[#faf5f7] rounded-xl border border-[#f0dce4]">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                            <!-- Buscar -->
                            <div>
                                <label class="block text-xs font-medium text-[#7a5a6a] mb-1">Buscar</label>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Buscar tareas..." 
                                       class="input-dark text-xs py-1.5 px-2 w-full">
                            </div>
                            
                            <!-- Estado -->
                            <div>
                                <label class="block text-xs font-medium text-[#7a5a6a] mb-1">Estado</label>
                                <select name="status" class="input-dark text-xs py-1.5 px-2 w-full">
                                    <option value="">Todos</option>
                                    <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="en_progreso" {{ request('status') == 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
                                    <option value="completada" {{ request('status') == 'completada' ? 'selected' : '' }}>Completada</option>
                                </select>
                            </div>
                            
                            <!-- Prioridad -->
                            <div>
                                <label class="block text-xs font-medium text-[#7a5a6a] mb-1">Prioridad</label>
                                <select name="priority" class="input-dark text-xs py-1.5 px-2 w-full">
                                    <option value="">Todas</option>
                                    <option value="baja" {{ request('priority') == 'baja' ? 'selected' : '' }}>Baja</option>
                                    <option value="media" {{ request('priority') == 'media' ? 'selected' : '' }}>Media</option>
                                    <option value="alta" {{ request('priority') == 'alta' ? 'selected' : '' }}>Alta</option>
                                </select>
                            </div>
                            
                            <!-- Responsable -->
                            <div>
                                <label class="block text-xs font-medium text-[#7a5a6a] mb-1">Responsable</label>
                                <select name="assignee_id" class="input-dark text-xs py-1.5 px-2 w-full">
                                    <option value="">Todos</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('assignee_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Ordenar -->
                            <div>
                                <label class="block text-xs font-medium text-[#7a5a6a] mb-1">Ordenar</label>
                                <select name="sort" class="input-dark text-xs py-1.5 px-2 w-full">
                                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Fecha creación</option>
                                    <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Título</option>
                                    <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Estado</option>
                                    <option value="priority" {{ request('sort') == 'priority' ? 'selected' : '' }}>Prioridad</option>
                                    <option value="due_date" {{ request('sort') == 'due_date' ? 'selected' : '' }}>Fecha vencimiento</option>
                                </select>
                            </div>
                            
                            <!-- Botones -->
                            <div class="flex items-end gap-2">
                                <button type="submit" class="btn-primary text-xs flex-1 py-1.5">Filtrar</button>
                                <a href="{{ route('projects.show', $project) }}" class="btn-outline text-xs flex-1 text-center py-1.5">Limpiar</a>
                            </div>
                        </div>
                    </form>

                    <!-- ========================================== -->
                    <!-- LISTA DE TAREAS - CON TEXTOS GRANDES -->
                    <!-- ========================================== -->
                    @if($tasks->count() > 0)
                        <div class="space-y-3 max-h-[500px] overflow-y-auto pr-1">
                            @foreach($tasks as $task)
                                <div class="border border-[#f0dce4] rounded-xl p-4 hover:shadow-md hover:border-[#e83a7a] transition-all">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="flex items-start gap-3 flex-1 min-w-0">
                                            <div class="mt-0.5">
                                                @if($task->status == 'completada')
                                                    <div class="w-5 h-5 rounded-full bg-[#e83a7a]/20 border border-[#e83a7a] flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-[#e83a7a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                    </div>
                                                @else
                                                    <div class="w-5 h-5 rounded-full border-2 border-[#d0b8c4] hover:border-[#e83a7a] transition cursor-pointer"></div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-[#1a1215] text-base hover:text-[#e83a7a] transition truncate">
                                                        {{ $task->title }}
                                                    </a>
                                                    @if($task->labels->count() > 0)
                                                        @foreach($task->labels as $label)
                                                            <span class="px-2 py-0.5 rounded-full text-xs text-white" style="background-color: {{ $label->color }}">
                                                                {{ $label->name }}
                                                            </span>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                <div class="flex flex-wrap items-center gap-4 mt-1 text-sm text-[#7a5a6a]">
                                                    @if($task->assignee)
                                                        <span class="flex items-center gap-1.5 text-sm">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                            {{ $task->assignee->name }}
                                                        </span>
                                                    @endif
                                                    @if($task->due_date)
                                                        <span class="flex items-center gap-1.5 text-sm {{ $task->due_date->isPast() && $task->status != 'completada' ? 'text-[#e63946] font-medium' : '' }}">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                            {{ $task->due_date->format('d/m/Y') }}
                                                            @if($task->due_date->isPast() && $task->status != 'completada')
                                                                <span class="text-[#e63946]">(Vencida)</span>
                                                            @endif
                                                        </span>
                                                    @endif
                                                    <span class="text-sm text-[#7a5a6a]">Creado: {{ $task->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 flex-shrink-0">
                                            <span class="badge text-sm px-2.5 py-1
                                                @if($task->status == 'pendiente') badge-pending
                                                @elseif($task->status == 'en_progreso') badge-progress
                                                @else badge-done @endif">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                            <span class="badge text-sm px-2.5 py-1
                                                @if($task->priority == 'baja') badge-low
                                                @elseif($task->priority == 'media') badge-medium
                                                @else badge-high @endif">
                                                {{ ucfirst($task->priority) }}
                                            </span>
                                            <div class="flex items-center gap-0.5 ml-1">
                                                @can('changeStatus', $task)
                                                    <form method="POST" action="{{ route('tasks.status', $task) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" onchange="this.form.submit()" class="text-sm border border-[#f0dce4] rounded-lg px-2 py-1 bg-white hover:border-[#e83a7a] focus:border-[#e83a7a] focus:ring-[#e83a7a] transition">
                                                            <option value="pendiente" {{ $task->status == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                                                            <option value="en_progreso" {{ $task->status == 'en_progreso' ? 'selected' : '' }}>🔄 En Progreso</option>
                                                            <option value="completada" {{ $task->status == 'completada' ? 'selected' : '' }}>✅ Completada</option>
                                                        </select>
                                                    </form>
                                                @endcan
                                                @can('assign', $task)
                                                    <form method="POST" action="{{ route('tasks.assign', $task) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="assignee_id" onchange="this.form.submit()" class="text-sm border border-[#f0dce4] rounded-lg px-2 py-1 bg-white hover:border-[#e83a7a] focus:border-[#e83a7a] focus:ring-[#e83a7a] transition">
                                                            <option value="">Sin asignar</option>
                                                            @foreach($users as $user)
                                                                <option value="{{ $user->id }}" {{ $task->assignee_id == $user->id ? 'selected' : '' }}>
                                                                    {{ $user->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                @endcan
                                                @can('update', $task)
                                                    <a href="{{ route('tasks.edit', $task) }}" class="text-[#e83a7a] hover:text-[#f06292] text-sm transition">✏️</a>
                                                @endcan
                                                @can('delete', $task)
                                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-[#e63946] hover:text-[#ef5350] text-sm transition" onclick="return confirm('¿Eliminar tarea?')">
                                                            🗑️
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $tasks->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-6">
                            <p class="text-[#7a5a6a] text-sm">No hay tareas en este proyecto.</p>
                            @can('create', [App\Models\Task::class, $project])
                                <a href="{{ route('projects.tasks.create', $project) }}" class="text-[#e83a7a] hover:text-[#f06292] text-sm font-medium transition">
                                    Crear la primera tarea →
                                </a>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleMemberForm() {
    const form = document.getElementById('memberForm');
    form.classList.toggle('hidden');
}
</script>
@endsection