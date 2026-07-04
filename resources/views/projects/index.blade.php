@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="py-12">
        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-6 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Total Proyectos</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalProjects ?? $projects->total() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-6 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Proyectos Activos</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $activeProjects ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-6 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Proyectos Completados</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $completedProjects ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-6 hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="p-3 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Tareas Pendientes</p>
                        <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Task::where('assignee_id', auth()->id())->where('status', 'pendiente')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Mis Proyectos</h2>
            @can('create', App\Models\Project::class)
                <a href="{{ route('projects.create') }}" class="btn-primary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Crear Proyecto
                </a>
            @endcan
        </div>

        <!-- Filtros avanzados -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-4 mb-6">
            <form method="GET" action="{{ route('projects.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Buscar proyectos..." 
                           class="w-full rounded-lg border-gray-200 bg-gray-50/80 focus:border-blue-400 focus:ring-blue-400 focus:bg-white transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                    <select name="status" class="w-full rounded-lg border-gray-200 bg-gray-50/80 focus:border-blue-400 focus:ring-blue-400 focus:bg-white transition text-sm">
                        <option value="">Todos</option>
                        <option value="activo" {{ request('status') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="completado" {{ request('status') == 'completado' ? 'selected' : '' }}>Completado</option>
                        <option value="archivado" {{ request('status') == 'archivado' ? 'selected' : '' }}>Archivado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ordenar por</label>
                    <select name="sort" class="w-full rounded-lg border-gray-200 bg-gray-50/80 focus:border-blue-400 focus:ring-blue-400 focus:bg-white transition text-sm">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Fecha creación</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nombre</option>
                        <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Estado</option>
                        <option value="updated_at" {{ request('sort') == 'updated_at' ? 'selected' : '' }}>Última actualización</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                    <div class="flex gap-2">
                        <select name="direction" class="flex-1 rounded-lg border-gray-200 bg-gray-50/80 focus:border-blue-400 focus:ring-blue-400 focus:bg-white transition text-sm">
                            <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                        <button type="submit" class="btn-primary text-sm">Filtrar</button>
                        <a href="{{ route('projects.index') }}" class="btn-outline text-sm">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de proyectos -->
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                    <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-600 transition">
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
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 min-h-[40px]">{{ Str::limit($project->description, 80) ?: 'Sin descripción' }}</p>
                            
                            <div class="flex justify-between items-center text-sm border-t border-gray-100 pt-3">
                                <div class="flex items-center gap-2 text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <span>{{ $project->members->count() }} miembros</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <span>{{ $project->tasks->count() }} tareas</span>
                                </div>
                            </div>

                            <div class="mt-4 flex gap-2 flex-wrap">
                                <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                    Ver detalles →
                                </a>
                                
                                @can('editar proyecto')
                                    @if($project->owner_id === auth()->id() || auth()->user()->hasRole('admin') || $project->members()->where('user_id', auth()->id())->wherePivot('project_role', 'lider')->exists())
                                        <a href="{{ route('projects.edit', $project) }}" class="text-gray-500 hover:text-gray-700 text-sm transition">Editar</a>
                                    @endif
                                @endcan

                                @can('eliminar proyecto')
                                    @if(auth()->user()->hasRole('admin') || $project->owner_id === auth()->id())
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 text-sm transition" onclick="return confirm('¿Estás seguro de eliminar este proyecto? Esta acción no se puede deshacer.')">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $projects->appends(request()->query())->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-100/80 p-12 text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">No hay proyectos disponibles</h3>
                <p class="text-gray-500 mb-4">Comienza creando tu primer proyecto.</p>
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