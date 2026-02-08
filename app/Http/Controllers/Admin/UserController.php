<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('created_at','desc')->get();
        return view('users.index', compact('users'));
    }
public function data()
{
    $users = \App\Models\User::with('roles')->orderBy('created_at', 'desc')->get();

    return response()->json([
        'data' => $users
    ]);
}

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([ 'name'=>'required', 'email'=>'required|email|unique:users,email', 'password'=>'required|min:6' ]);
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        $user->roles()->sync($request->roles ?? []);
        return redirect()->route('users.index')->with('success','User created');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user','roles'));
    }

    public function show(User $user)
    {
        $roles = Role::all();
        return view('users.show', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([ 'name'=>'required', 'email'=>'required|email|unique:users,email,'.$user->id ]);
        $data = ['name'=>$request->name,'email'=>$request->email];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        $user->roles()->sync($request->roles ?? []);
        return redirect()->route('users.index')->with('success','User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','User deleted');
    }
}
