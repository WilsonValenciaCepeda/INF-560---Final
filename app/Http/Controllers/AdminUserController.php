<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AdminUserController extends Controller
{
    use AuthorizesRequests;

    // ELIMINAR COMPLETAMENTE EL __construct()
    // No uses $this->middleware() aquí

    public function index()
    {
        $users = User::with('roles')->paginate(10);
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        if ($user->id === auth()->id()) {
            return back()->with('error', '❌ No puedes cambiar tu propio rol.');
        }

        $user->syncRoles([$request->role]);

        return back()->with('success', '✅ Rol asignado exitosamente.');
    }
}