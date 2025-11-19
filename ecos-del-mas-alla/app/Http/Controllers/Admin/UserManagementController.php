<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function updateRole(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:' . implode(',', array_keys(User::getAvailableRoles()))],
        ]);

        $usuario->update($validated);

        return back()->with('status', 'Rol actualizado correctamente.');
    }

    public function togglePrivileges(User $usuario)
    {
        if ($usuario->isAdmin()) {
            return back()->withErrors(['user' => 'Los administradores ya cuentan con privilegios completos.']);
        }

        $usuario->update([
            'admin_privileges' => ! $usuario->admin_privileges,
        ]);

        return back()->with('status', 'Privilegios actualizados.');
    }

    public function destroy(User $usuario)
    {
        if (auth()->id() === $usuario->id) {
            return back()->withErrors(['user' => 'No puedes eliminar tu propio usuario.']);
        }

        $usuario->delete();

        return back()->with('status', 'Usuario eliminado.');
    }
}

