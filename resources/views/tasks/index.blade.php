@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="fade-in">
        <!-- Encabezado -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[#1a1a2e]">📁 Mis Proyectos</h1>
                <p class="text-[#6b5b66] text-sm mt-1">Gestiona todos tus proyectos desde un solo lugar</p>
            </div>
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-primary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nuevo Proyecto
                </a>
            @endcan
        </div>

        <!-- Estadísticas rápidas -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-[#fce4ec] px-4 py-3 shadow-sm">
                <p class="text-xs text-[#6b5b66] font-medium">Total</p>
                <p class="text-xl font-bold text-[#1a1a2e]">{{ $totalProjects ?? $projects->total() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#fce4ec] px-4 py-3 shadow-sm">
                <p class="text-xs text-[#6b5b66] font-medium">Activos</p>
                <p class="text-xl font-bold text-[#e83a7a]">{{ $activeProjects ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#fce4ec] px-4 py-3 shadow-sm">
                <p class="text-xs text-[#6b5b66] font-medium">Completados</p>
                <p class="text-xl font-bold text-[#e63946]">{{ $completedProjects ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#fce4ec] px-4 py-3 shadow-sm">
                <p class="text-xs text-[#6b5b66] font-medium">Miembros</p>
                <p class="text-xl font-bold text-[#e83a7a]">{{ Auth::user()->projects()->count() }}</p>
            </div>
        </div>

        <!-- Filtros -->
        <div class="card p-4 mb-8">
            <form method="GET" action="{{ route('projects.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="lg:col-span-2">
                    <label class="block text-xs font-medium text-[#6b5b66] mb-1">Buscar</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Buscar proyectos..." 
                           class="input-dark">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#6b5b66] mb-1">Estado</label>
                    <select name="status" class="input-dark">
                        <option value="">Todos</option>
                        <option value="activo" {{ request('status') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="completado" {{ request('status') == 'completado' ? 'selected' : '' }}>Completado</option>
                        <option value="archivado" {{ request('status') == 'archivado' ? 'selected' : '' }}>Archivado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#6b5b66] mb-1">Ordenar por</label>
                    <select name="sort" class="input-dark">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Fecha creación</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nombre</option>
                        <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Estado</option>
                        <option value="updated_at" {{ request('sort') == 'updated_at' ? 'selected' : '' }}>Última actualización</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary text-sm flex-1">Filtrar</button>
                    <a href="{{ route('projects.index') }}" class="btn-outline text-sm flex-1 text-center">Limpiar</a>
                </div>
            </form>
        </div>

        <!-- Lista de proyectos -->
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <div class="card p-6 hover:shadow-lg hover:shadow-rose-100/50 transition-all duration-300 hover:-translate-y-1 fade-in">
                        <div class="flex justify-between items-start gap-3 mb-3">
                            <h3 class="text-lg font-semibold text-[#1a1a2e] line-clamp-1">
                                <a href="{{ route('projects.show', $project) }}" class="hover:text-[#e83a7a] transition">
                                    {{ $project->name }}
                                </a>
                            </h3>
                            <span class="badge 
                                @if($project->status == 'activo') badge-active
                                @elseif($project->status == 'completado') badge-completed
                                @else badge-archived @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-[#6b5b66] mb-4 line-clamp-2 min-h-[40px]">
                            {{ Str::limit($project->description, 80) ?: 'Sin descripción' }}
                        </p>
                        
                        <div class="flex items-center gap-4 text-sm text-[#6b5b66] border-t border-[#fce4ec] pt-3">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                {{ $project->members->count() }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                {{ $project->tasks->count() }}
                            </span>
                            <span class="text-xs text-[#b895a3] ml-auto">
                                {{ $project->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <a href="{{ route('projects.show', $project) }}" class="text-[#e83a7a] hover:text-[#f06292] text-sm font-medium flex items-center gap-1 transition">
                                Ver detalles 
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            @can('editar proyecto')
                                @if($project->owner_id === auth()->id() || auth()->user()->hasRole('admin') || $project->members()->where('user_id', auth()->id())->wherePivot('project_role', 'lider')->exists())
                                    <a href="{{ route('projects.edit', $project) }}" class="text-[#6b5b66] hover:text-[#1a1a2e] text-sm transition">Editar</a>
                                @endif
                            @endcan
                            @can('eliminar proyecto')
                                @if(auth()->user()->hasRole('admin') || $project->owner_id === auth()->id())
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#e63946] hover:text-[#ef5350] text-sm transition" onclick="return confirm('¿Eliminar este proyecto? Esta acción no se puede deshacer.')">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $projects->appends(request()->query())->links() }}
            </div>
        @else
            <div class="card p-12 text-center fade-in">
                <div class="w-20 h-20 bg-[#fce4ec] rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-[#b895a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-[#1a1a2e] mb-2">No hay proyectos disponibles</h3>
                <p class="text-[#6b5b66] text-sm mb-4">Comienza creando tu primer proyecto.</p>
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="btn-primary text-sm inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Crear Proyecto
                    </a>
                @endcan
            </div>
        @endif
    </div>
</div>
@endsection