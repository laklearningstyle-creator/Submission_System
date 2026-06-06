@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">

    <h1 class="text-4xl font-bold text-slate-800">

        User Management

    </h1>

    <a href="#"
       class="bg-blue-600 hover:bg-blue-700
              text-white px-6 py-3 rounded-xl shadow">

        + Add User

    </a>

</div>

<div class="bg-white rounded-2xl shadow-xl overflow-hidden">

    <table class="w-full">

        <thead class="bg-slate-800 text-white">

            <tr>

                <th class="p-5 text-left">ID</th>

                <th class="p-5 text-left">Role</th>

                <th class="p-5 text-left">Full Name</th>

                <th class="p-5 text-left">Email</th>

                <th class="p-5 text-left">Username</th>

                <th class="p-5 text-left">Status</th>

                <th class="p-5 text-center">Action</th>

            </tr>

        </thead>

        <tbody>

            <tr class="border-b hover:bg-slate-50">

                <td class="p-5">1</td>

                <td class="p-5">Admin</td>

                <td class="p-5">Admin User</td>

                <td class="p-5">admin@test.com</td>

                <td class="p-5">admin</td>

                <td class="p-5">

                    <span class="bg-green-100
                                 text-green-700
                                 px-3 py-1 rounded-full">

                        Active

                    </span>

                </td>

                <td class="p-5">

                    <div class="flex justify-center gap-3">

                        <button
                          class="bg-yellow-500 text-white
                                 px-4 py-2 rounded">

                            Edit

                        </button>

                        <button
                          class="bg-red-600 text-white
                                 px-4 py-2 rounded">

                            Delete

                        </button>

                    </div>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection