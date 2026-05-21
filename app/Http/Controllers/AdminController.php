<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Survey;

class AdminController extends Controller
{
    public function index()
{
    $users = User::latest()->paginate(5);

    return view('admin.user', compact('users'));
}


public function create()
{
    return view('admin.create-user');
}

public function store(Request $request)
{
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role, // admin selects role
    ]);

    return redirect('/admin')->with('success', 'User created');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    if (auth()->id() == $user->id) {
        return back()->with('error', 'You cannot delete your own account');
    }

    $user->delete();

    return back()->with('success', 'User deleted successfully');
}

public function edit($id)
{
    $user = User::findOrFail($id);

    return view('admin.edit-user', compact('user'));
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
    ]);

    return redirect('/admin')->with('success', 'User updated successfully');
}

public function index2()
{
    $surveys = Survey::with('user')
                ->latest()
                ->paginate(5);

    return view('admin.survey', compact('surveys'));
}

}