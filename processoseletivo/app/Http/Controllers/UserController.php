<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
// TODO: Requests específicos + Policies para roles

class UserController extends Controller
{
    public function index() { return User::select('id','name','email','role')->paginate(20); }
    public function show(User $user) { return $user->only(['id','name','email','role']); }

    public function store(Request $request)
    {
        // TODO: validar + autorizar por role (admin)
        $data = $request->validate([
            'name' => ['required','string'],
            'email'=> ['required','email','unique:users,email'],
            'password'=> ['required','min:6'],
            'role' => ['required','in:admin,operator'],
        ]);
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        return response()->json($user->only(['id','name','email','role']), 201);
    }

    public function update(Request $request, User $user)
    {
        // TODO: validar + autorizar por role (admin)
        $data = $request->validate([
            'name' => ['sometimes','string'],
            'email'=> ['sometimes','email','unique:users,email,'.$user->id],
            'password'=> ['sometimes','min:6'],
            'role' => ['sometimes','in:admin,operator'],
        ]);
        if (isset($data['password'])) $data['password'] = bcrypt($data['password']);
        $user->update($data);
        return $user->only(['id','name','email','role']);
    }

    public function destroy(User $user)
    {
        // TODO: autorizar por role (admin)
        $user->delete();
        return response()->noContent();
    }
}
