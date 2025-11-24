<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('admin-access');
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function edit($id)
    {
        Gate::authorize('admin-access');
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        Gate::authorize('admin-access');
        
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|unique:users,username,'.$user->id,
            'role' => 'required',
        ]);

        $data = [
            'username' => $request->username,
            'role' => $request->role,
            'is_active' => $request->has('is_active') 
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function create()
    {
        Gate::authorize('admin-access');
        return view('users.create');
    }

    public function store(Request $request) {
        Gate::authorize('admin-access');
        
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required',
            'role' => 'required',
        ]);
    
        User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'is_active' => $request->has('is_active')
        ]);
    
        return redirect()->route('todos.index');
    }
}