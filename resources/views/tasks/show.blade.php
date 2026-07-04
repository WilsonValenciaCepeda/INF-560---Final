@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="py-12">
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $task->title }}</h2>
                        <p class="text-gray-600">Proyecto: <a href="{{ route('projects.show', $task->project) }}" class="text-blue-600 hover:underline">{{ $task->project->name }}</a></p>
                    </div>
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('projects.show', $task->project) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            ← Volver
                        </a>
                        @can('update', $task)
                            <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                ✏️ Editar
                            </a>
                        @endcan
                    </div>
                </div>

                <!-- Información de la tarea -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded">
                        <h4 class="text-sm font-medium text-gray-500">Estado</h4>
                        @can('changeStatus', $task)
                            <form method="POST" action="{{ route('tasks.status', $task) }}" class="mt-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                    <option value="pendiente" {{ $task->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="en_progreso" {{ $task->status == 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
                                    <option value="completada" {{ $task->status == 'completada' ? 'selected' : '' }}>Completada</option>
                                </select>
                            </form>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs
                                @if($task->status == 'pendiente') bg-yellow-100 text-yellow-800
                                @elseif($task->status == 'en_progreso') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        @endcan
                    </div>

                    <div class="bg-gray-50 p-4 rounded">
                        <h4 class="text-sm font-medium text-gray-500">Prioridad</h4>
                        <span class="px-2 py-1 rounded-full text-xs
                            @if($task->priority == 'baja') bg-gray-100 text-gray-800
                            @elseif($task->priority == 'media') bg-orange-100 text-orange-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </div>

                    <div class="bg-gray-50 p-4 rounded">
                        <h4 class="text-sm font-medium text-gray-500">Responsable</h4>
                        @can('assign', $task)
                            <form method="POST" action="{{ route('tasks.assign', $task) }}" class="mt-1">
                                @csrf
                                @method('PATCH')
                                <select name="assignee_id" onchange="this.form.submit()" 
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                    <option value="">Sin asignar</option>
                                    @foreach($task->project->members as $member)
                                        <option value="{{ $member->id }}" {{ $task->assignee_id == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <p>{{ $task->assignee ? $task->assignee->name : 'Sin asignar' }}</p>
                        @endcan
                    </div>

                    @if($task->due_date)
                        <div class="bg-gray-50 p-4 rounded">
                            <h4 class="text-sm font-medium text-gray-500">Fecha de Vencimiento</h4>
                            <p class="{{ $task->due_date->isPast() && $task->status != 'completada' ? 'text-red-600 font-semibold' : '' }}">
                                {{ $task->due_date->format('d/m/Y') }}
                                @if($task->due_date->isPast() && $task->status != 'completada')
                                    <span class="text-red-600">(Vencida)</span>
                                @endif
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Descripción -->
                @if($task->description)
                    <div class="bg-gray-50 p-4 rounded mb-6">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Descripción</h4>
                        <p>{{ $task->description }}</p>
                    </div>
                @endif

                <!-- Etiquetas -->
                @if($task->labels->count() > 0)
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Etiquetas</h4>
                        <div class="flex gap-2 flex-wrap">
                            @foreach($task->labels as $label)
                                <span class="px-2 py-1 rounded-full text-xs text-white" style="background-color: {{ $label->color }}">
                                    {{ $label->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Comentarios -->
                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-semibold mb-4">💬 Comentarios</h3>

                    <!-- Formulario para comentar -->
                    @can('create', [App\Models\Comment::class, $task])
                        <form action="{{ route('comments.store', $task) }}" method="POST" class="mb-6">
                            @csrf
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <textarea name="body" rows="2" 
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('body') border-red-500 @enderror"
                                              placeholder="Escribe un comentario...">{{ old('body') }}</textarea>
                                    @error('body')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="flex items-end">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Comentar
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endcan

                    <!-- Lista de comentarios -->
                    @if($task->comments->count() > 0)
                        <div class="space-y-4">
                            @foreach($task->comments as $comment)
                                <div class="bg-gray-50 p-4 rounded">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="font-medium">{{ $comment->user->name }}</span>
                                            <span class="text-sm text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        @can('delete', $comment)
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm" onclick="return confirm('¿Eliminar comentario?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                    <p class="mt-2 text-gray-700">{{ $comment->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No hay comentarios aún.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection