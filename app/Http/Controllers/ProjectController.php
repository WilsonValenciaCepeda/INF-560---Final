<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        // ==========================================
        // CONSULTA PARA LISTAR PROYECTOS (PAGINADOS)
        // ==========================================
        if (Auth::user()->hasRole('admin')) {
            // Admin ve TODOS los proyectos
            $query = Project::query();
        } else {
            // Usuarios normales ven solo sus proyectos
            $query = Project::whereHas('members', function ($q) {
                $q->where('user_id', Auth::id());
            })->orWhere('owner_id', Auth::id());
        }

        // Filtros avanzados
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $allowedSorts = ['name', 'status', 'created_at', 'updated_at'];
        
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        // Proyectos paginados (para la lista)
        $projects = $query->paginate(10)->withQueryString();

        // ==========================================
        // ESTADÍSTICAS - TOTALES GLOBALES
        // ==========================================
        
        // Total de proyectos en el sistema (sin filtros)
        $totalProjects = Project::count();
        
        // Proyectos activos en el sistema
        $activeProjects = Project::where('status', 'activo')->count();
        
        // Proyectos completados en el sistema
        $completedProjects = Project::where('status', 'completado')->count();

        return view('projects.index', compact('projects', 'totalProjects', 'activeProjects', 'completedProjects'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);
        
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);
        
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'owner_id' => Auth::id(),
        ]);

        $project->members()->attach(Auth::id(), ['project_role' => 'lider']);

        return redirect()->route('projects.show', $project)
            ->with('success', '✅ Proyecto creado exitosamente.');
    }

    public function show(Project $project, Request $request)
    {
        $this->authorize('view', $project);
        
        $query = $project->tasks()->with(['assignee', 'labels', 'comments']);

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

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $allowedSorts = ['title', 'status', 'priority', 'due_date', 'created_at'];
        
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        $tasks = $query->paginate(10)->withQueryString();
        $users = User::all();
        
        $taskStats = [
            'total' => $project->tasks->count(),
            'pending' => $project->tasks->where('status', 'pendiente')->count(),
            'in_progress' => $project->tasks->where('status', 'en_progreso')->count(),
            'completed' => $project->tasks->where('status', 'completada')->count(),
        ];

        return view('projects.show', compact('project', 'tasks', 'users', 'taskStats'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        
        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        
        $project->update($request->validated());

        return redirect()->route('projects.show', $project)
            ->with('success', '✅ Proyecto actualizado exitosamente.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', '🗑️ Proyecto eliminado exitosamente.');
    }
}