<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // LIST 
    public function index()
    {
        $users = User::with('roleModel')->latest()->get();

        $roles = Role::all();

        return view('admin.users', compact('users', 'roles'));
    }

    // STORE - create a new user
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:55',
            'email'    => 'required|email|unique:' . TBL_USERS . ',email',
            'password' => 'required|min:6',
            'role'     => 'required|exists:' . TBL_ROLES . ',slug',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'is_delete' => 0,
        ]);

        return back()->with('success', USER_CREATED);
    }

    // UPDATE ROLE
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|exists:' . TBL_ROLES . ',slug',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['role' => USER_SELF_ROLE]);
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', $user->name . USER_ROLE_UPDATED);
    }

    // DESTROY
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => USER_SELF_DELETE]);
        }

        $user->update(['is_delete' => 1]);

        return back()->with('success', USER_DELETED);
    }
}