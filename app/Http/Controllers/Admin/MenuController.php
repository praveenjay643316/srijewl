<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::whereNull('parent_id')->orderBy('order')->get();
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $parents = Menu::whereNull('parent_id')->get();
        return view('menus.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate(['title'=>'required']);
        Menu::create($request->only(['title','route','module','action','parent_id','order']));
        return redirect()->route('menus.index')->with('success','Menu created');
    }

    public function edit(Menu $menu)
    {
        $parents = Menu::whereNull('parent_id')->where('id','!=',$menu->id)->get();
        return view('menus.edit', compact('menu','parents'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate(['title'=>'required']);
        $menu->update($request->only(['title','route','module','action','parent_id','order']));
        return redirect()->route('menus.index')->with('success','Menu updated');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return back()->with('success','Menu deleted');
    }
}
