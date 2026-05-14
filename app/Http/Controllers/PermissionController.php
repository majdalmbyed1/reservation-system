<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function showPermissions()
    {
        return response()->json(['the permissions are' => Permission::get()]);
    }
    public function givePermission(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'required',
            'permissions.*' => 'exists:permissions,id'
        ]);
        $permissions = $request->input('permissions', []);
        $role->givePermissionTo($permissions);
        // $user->permissions()->sync($permissions);
        return response()->json([
            'message' => 'permission added to user',
            'permissions' => $role->permissions->pluck('name')
        ], 200);
    }

    public function showUserPermissions(Role $role)

    {
        return response()->json(['the permissions are' => $role->permissions->pluck('name')]);
    }


    public function deletePermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'required',
            'permissions.*' => 'exists:permissions,id'
        ]);
        $permissions = $request->input('permissions', []);
        $role->revokePermissionTo($permissions);
        return response()->json([
            'message' => 'permission deleted from role',
            'permissions' => $role->permissions->pluck('name')
        ], 200);
    }
}
