<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')
                    ->paginate(10);

        return view('users.index',
            compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('users.create',
            compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'role_id' => 'required',

            'full_name' => 'required|max:100',

            'email' => 'required|email|unique:users,email',

            'phone' => 'nullable|max:20',

            'username' => 'required|unique:users,username',

            'password' => 'required|min:6',

            'status' => 'required'

        ]);

        User::create([

            'role_id' => $request->role_id,

            'full_name' => $request->full_name,

            'email' => $request->email,

            'phone' => $request->phone,

            'username' => $request->username,

            'password' => Hash::make(
                $request->password
            ),

            'status' => $request->status

        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User created successfully.'
            );
    }

    public function show($id)
    {
        $user = User::with('role')
                    ->findOrFail($id);

        return view('users.show',
            compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = Role::all();

        return view('users.edit',
            compact(
                'user',
                'roles'
            ));
    }

    public function update(
        Request $request,
        $id
    )
    {
        $user = User::findOrFail($id);

        $request->validate([

            'role_id'=>'required',

            'full_name'=>'required',

            'email'=>'required|email|unique:users,email,'
                .$user->user_id.',user_id',

            'username'=>'required|unique:users,username,'
                .$user->user_id.',user_id'

        ]);

        $data=[

            'role_id'=>$request->role_id,

            'full_name'=>$request->full_name,

            'email'=>$request->email,

            'phone'=>$request->phone,

            'username'=>$request->username,

            'status'=>$request->status

        ];

        if($request->password){

            $data['password']
                = Hash::make(
                    $request->password
                );
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User updated successfully.'
            );
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'User deleted successfully.'
            );
    }
}