<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    // ELIMINAR EL __construct() COMPLETAMENTE

    public function index(Project $project, Request $request)
    {
        $this->authorize('view', $project);
        
        $query = $project->tasks();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assignee_id')) {
            $query->where('assignee_id', $request->assignee_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('due_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('due_date', '<=', $request->date_to);
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $allowedSorts = ['title', 'status', 'priority', 'due_date', 'created_at'];
        
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        $tasks = $query->with(['assignee', 'labels'])->paginate(10)->withQueryString();
        $users = User::all();

        return view('tasks.index', compact('project', 'tasks', 'users'));
    }

    public function create(Project $project)
    {
        $this->authorize('create', [Task::class, $project]);
        
        $users = User::all();
        return view('tasks.create', compact('project', 'users'));
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);
        
        // ==========================================
        // VALIDACIÓN PARA COLABORADOR
        // Si es Colaborador, se asigna a sí mismo
        // ==========================================
        $assigneeId = $request->assignee_id;
        
        if (auth()->user()->hasRole('colaborador')) {
            // El colaborador siempre se asigna a sí mismo
            $assigneeId = auth()->id();
        }
        
        $task = $project->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'assignee_id' => $assigneeId,
        ]);

        return redirect()->route('projects.show', $project)
            ->with('success', '✅ Tarea creada exitosamente.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        
        $task->load(['project', 'assignee', 'comments.user', 'labels']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        
        // ==========================================
        // VALIDACIÓN PARA COLABORADOR EN EDICIÓN
        // Si es Colaborador, solo puede editar tareas asignadas a él
        // ==========================================
        $data = $request->validated();
        
        if (auth()->user()->hasRole('colaborador')) {
            // El colaborador no puede cambiar el responsable
            unset($data['assignee_id']);
            // El colaborador no puede cambiar la prioridad
            // (opcional, puedes permitir o no)
        }
        
        $task->update($data);

        return redirect()->route('projects.show', $task->project)
            ->with('success', '✅ Tarea actualizada exitosamente.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $project = $task->project;
        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', '🗑️ Tarea eliminada exitosamente.');
    }

    public function status(Request $request, Task $task)
    {
        $this->authorize('changeStatus', $task);

        $request->validate([
            'status' => 'required|in:pendiente,en_progreso,completada',
        ]);

        $task->update(['status' => $request->status]);

        $statusMessages = [
            'pendiente' => '⏳ Tarea marcada como Pendiente',
            'en_progreso' => '🔄 Tarea marcada como En Progreso',
            'completada' => '✅ Tarea completada exitosamente'
        ];

        return back()->with('success', $statusMessages[$request->status] ?? 'Estado actualizado.');
    }

    public function assign(Request $request, Task $task)
    {
        $this->authorize('assign', $task);

        $request->validate([
            'assignee_id' => 'required|exists:users,id',
        ]);

        $assignee = User::find($request->assignee_id);
        $task->update(['assignee_id' => $request->assignee_id]);

        return back()->with('success', "👤 Tarea reasignada a {$assignee->name} exitosamente.");
    }
}