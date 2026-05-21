<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function index(){
        $users = User::with('roles', 'permissions')->get();
        return view("user.index",compact("users"));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required'
        ]);
        $user->syncRoles([$request->role]);
        return redirect()->route('users.index')
            ->with('success', 'User role updated successfully');
    }
}
