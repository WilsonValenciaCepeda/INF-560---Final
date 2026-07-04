<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPolicy
{
    use HandlesAuthorization;

    public function before($user, $ability)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function create(User $user, $task): bool
    {
        // Puede comentar si:
        // 1. Tiene el permiso 'comentar'
        // 2. Es miembro del proyecto (incluyendo invitados)
        return $user->can('comentar') &&
               $task->project->members()->where('user_id', $user->id)->exists();
    }

    public function delete(User $user, Comment $comment): bool
    {
        // Puede eliminar si:
        // 1. Tiene el permiso 'comentar'
        // 2. Es dueño del proyecto O es el autor del comentario
        return $user->can('comentar') && (
            $comment->task->project->owner_id === $user->id ||
            $comment->user_id === $user->id
        );
    }
}