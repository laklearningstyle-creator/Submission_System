<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles=Role::all();

        return view('roles.index',compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'role_name'=>'required'

        ]);

        Role::create([

            'role_name'=>$request->role_name

        ]);

        return redirect()
            ->route('roles.index')
            ->with('success','Role created successfully.');
    }

    public function edit($id)
    {
        $role=Role::findOrFail($id);

        return view('roles.edit',compact('role'));
    }

    public function update(Request $request,$id)
    {
        $role=Role::findOrFail($id);

        $request->validate([

            'role_name'=>'required'

        ]);

        $role->update([

            'role_name'=>$request->role_name

        ]);

        return redirect()
            ->route('roles.index')
            ->with('success','Role updated successfully.');
    }

    public function destroy($id)
    {
        Role::destroy($id);

        return redirect()
            ->route('roles.index')
            ->with('success','Role deleted successfully.');
    }
}