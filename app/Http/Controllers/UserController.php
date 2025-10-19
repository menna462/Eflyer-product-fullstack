<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('backend.users', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("backend.user.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        User::create([
            "id" =>$request->id,
            "name" =>$request->name,
            "email" =>$request->email,
            "password" =>$request->password,
            "role" =>$request->role,
        ]);
        return redirect()->route("users")->with("message", "Creeted successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $users = User::findOrFail($id);
        return view('backend.user.show', compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::findOrFail($id);
        return view('backend.user.edit', ["result" => $users]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $old_id = $request->old_id;
        $users = User::findOrFail($old_id);

        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($old_id),
            ],
            'password' => 'required|min:8', // لم يتم تغييره
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        $users->update([
            "name" => $request->name,
            "email" => $request->email,
            "password" => bcrypt($request->password), // لم يتم تغييره
            "role" => $request->role,

        ]);

        return redirect()->route("users")->with("message", "Updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $users = User::findOrFail($id);
        $users->delete();
        return redirect()->route("users")->with("message", "Deleted successfully");
    }
}
