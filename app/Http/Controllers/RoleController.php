<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;

class RoleController extends Controller
{
    public static array $allPermissions = [
        PERM_VISITOR_PASS     => 'Create Visitor Pass',
        PERM_APPROVE_PASSES   => 'Approve / Reject Passes',
        PERM_USER_MANAGEMENT  => 'User Management',
        PERM_ROLES_MANAGEMENT => 'Roles and Permissions',
    ];

    // LIST
    public function index()
    {
        $roles          = Role::withCount('users')->get();
        $allPermissions = self::$allPermissions;

        return view('admin.roles', compact('roles', 'allPermissions'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'required|string|max:100|unique:' . TBL_ROLES . ',slug|regex:/^[a-z0-9_]+$/',
            'permissions' => 'array',
        ]);

        Role::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'permissions' => $request->permissions ?? [],
        ]);

        return back()->with('success', ROLE_CREATED);
    }

    // UPDATE 
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'permissions' => 'array',
        ]);

        $role = Role::findOrFail($id);

        if ($role->slug === ROLE_ADMIN) {
            $permissions = array_unique(
                array_merge($request->permissions ?? [], [
                    PERM_ROLES_MANAGEMENT,
                    PERM_USER_MANAGEMENT,
                    PERM_APPROVE_PASSES,
                    PERM_VISITOR_PASS,
                ])
            );
        } else {
            $permissions = $request->permissions ?? [];
        }

        $role->update([
            'name'        => $request->name,
            'permissions' => $permissions,
        ]);

        return back()->with('success', ROLE_UPDATED);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        if (in_array($role->slug, [ROLE_ADMIN, ROLE_RESIDENT])) {
            return back()->withErrors(['delete' => ROLE_DELETE_DEFAULT]);
        }

        \Illuminate\Support\Facades\DB::table(TBL_USERS)
            ->where('role', $role->slug)
            ->where('is_delete', 0)
            ->update(['role' => ROLE_RESIDENT]);

        $role->update(['is_delete' => 1]);

        return back()->with('success', ROLE_DELETED);
    }
}