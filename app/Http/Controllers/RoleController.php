<?php

namespace App\Http\Controllers;

use App\RoleEnum;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function showRoles()
    {
        return response()->json(['the roles are' => Role::get()]);
    }

    public function deleteRoles(Role $role)
    {
        $roles = Role::get($role)->delete;
        return response()->json(['message' => 'the role {$roles} is deleted']);
    }
}
