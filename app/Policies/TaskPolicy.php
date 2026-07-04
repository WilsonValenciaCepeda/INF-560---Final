<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function before($user, $ability)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function viewAny(User $user, $project): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $task->project->members()->where('user_id', $user->id)->exists() ||
               $task->project->owner_id === $user->id;
    }

    // ==========================================
    // CREAR TAREA - Colaborador PUEDE crear si es miembro del proyecto
    // ==========================================
    public function create(User $user, $project): bool
    {
        // Admin y Líder pueden crear tareas
        if ($user->hasRole('admin') || $user->hasRole('lider')) {
            return $user->can('crear tarea') && (
                $project->owner_id === $user->id ||
                $project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
            );
        }

        // ==========================================
        // COLABORADOR: Puede crear tareas SI es miembro del proyecto
        // ==========================================
        if ($user->hasRole('colaborador')) {
            return $user->can('crear tarea') && 
                   $project->members()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    // ==========================================
    // EDITAR TAREA - Colaborador SOLO puede editar tareas asignadas a él
    // ==========================================
    public function update(User $user, Task $task): bool
    {
        // Admin y Líder pueden editar cualquier tarea del proyecto
        if ($user->hasRole('admin') || $user->hasRole('lider')) {
            return $user->can('crear tarea') && (
                $task->project->owner_id === $user->id ||
                $task->project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
            );
        }

        // ==========================================
        // COLABORADOR: Solo puede editar tareas asignadas a él
        // ==========================================
        if ($user->hasRole('colaborador')) {
            return $user->can('crear tarea') && 
                   $task->assignee_id === $user->id;
        }

        return false;
    }

    public function changeStatus(User $user, Task $task): bool
    {
        return (
            $task->project->owner_id === $user->id ||
            $task->project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists() ||
            $task->assignee_id === $user->id
        );
    }

    public function delete(User $user, Task $task): bool
    {
        // Solo admin, dueño y líderes pueden eliminar
        return $user->can('crear tarea') && (
            $task->project->owner_id === $user->id ||
            $task->project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
        );
    }

    public function assign(User $user, Task $task): bool
    {
        // Solo admin, dueño y líderes pueden reasignar
        return $user->can('asignar tarea') && (
            $task->project->owner_id === $user->id ||
            $task->project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
        );
    }
}