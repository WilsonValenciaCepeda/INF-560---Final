<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <--- IMPORTANTE

class MemberController extends Controller
{
    use AuthorizesRequests; // <--- AGREGAR ESTA LÍNEA

    public function store(Request $request, Project $project)
    {
        $this->authorize('manageMembers', $project);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'project_role' => 'required|in:lider,colaborador,invitado',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verificar si el usuario ya es miembro
        if ($project->members()->where('user_id', $request->user_id)->exists()) {
            return back()->with('error', '❌ El usuario ya es miembro del proyecto.');
        }

        $project->members()->attach($request->user_id, [
            'project_role' => $request->project_role,
        ]);

        return back()->with('success', '✅ Miembro agregado exitosamente.');
    }

    public function destroy(Project $project, User $user)
    {
        $this->authorize('manageMembers', $project);

        if ($project->owner_id === $user->id) {
            return back()->with('error', '❌ No puedes eliminar al propietario del proyecto.');
        }

        $project->members()->detach($user->id);

        return back()->with('success', '✅ Miembro eliminado exitosamente.');
    }

    public function updateRole(Request $request, Project $project, User $user)
    {
        $this->authorize('manageMembers', $project);

        $validator = Validator::make($request->all(), [
            'project_role' => 'required|in:lider,colaborador,invitado',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($project->owner_id === $user->id) {
            return back()->with('error', '❌ No puedes cambiar el rol del propietario.');
        }

        $project->members()->updateExistingPivot($user->id, [
            'project_role' => $request->project_role,
        ]);

        return back()->with('success', '✅ Rol del miembro actualizado exitosamente.');
    }
}