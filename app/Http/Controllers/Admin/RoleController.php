<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Menu;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('created_at', 'desc')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles,name']);
        Role::create(['name' => $request->name]);
        return redirect()->route('roles.index')->with('success', 'Role created');
    }
    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }
    public function update(Request $request, Role $role)
    {
        $request->validate(['name' => 'required|unique:roles,name,' . $role->id]);
        $role->update(['name' => $request->name, 'status' => $request->status]);
        return redirect()->route('roles.index')->with('success', 'Role updated');
    }
    public function destroy(Role $role)
    {
        $role->delete();
        return back()->with('success', 'Role deleted');
    }

    public function editPermissions($id)
{
    $role = Role::with('permissions')->findOrFail($id);

    $permissions = Permission::all()->groupBy('module');

    return view('roles.permissions', compact('role', 'permissions'));
}


    public function updatePermissions(Request $request, Role $role)
    {
        $role->permissions()->detach();
        $perms = $request->input('permissions', []);
        foreach ($perms as $pid => $val) {
            $role->permissions()->attach($pid, ['allowed' => true]);
        }
        return redirect()->route('roles.index')->with('success', 'Permissions updated');
    }

    public function createPermission()
    {
        $menus = Menu::all();
        return view('roles.create-permission',compact('menus'));
    }

    public function storePermission(Request $request)
    {
        $request->validate([
            'module' => 'required|string|max:255',
            'actions' => 'required|array'
        ]);

        foreach ($request->actions as $action) {
            Permission::firstOrCreate([
                'module' => $request->module,
                'action' => $action
            ]);
        }

        return redirect()->route('roles.index')->with('success','Permission(s) created!');
    }
}
