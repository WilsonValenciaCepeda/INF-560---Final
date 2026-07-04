<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    public function before($user, $ability)
    {
        // Admin tiene todos los permisos
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        // Puede ver si es miembro del proyecto
        return $project->members()->where('user_id', $user->id)->exists() ||
               $project->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('crear proyecto');
    }

    public function update(User $user, Project $project): bool
    {
        // Puede editar si es owner o líder del proyecto
        return $user->can('editar proyecto') && (
            $project->owner_id === $user->id ||
            $project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
        );
    }

public function delete(User $user, Project $project): bool
{
    // Solo el owner puede eliminar
    return $user->can('eliminar proyecto') && $project->owner_id === $user->id;
}

    public function manageMembers(User $user, Project $project): bool
    {
        // Puede gestionar miembros si es owner o líder
        return $user->can('gestionar miembros') && (
            $project->owner_id === $user->id ||
            $project->members()->where('user_id', $user->id)->wherePivot('project_role', 'lider')->exists()
        );
    }
}