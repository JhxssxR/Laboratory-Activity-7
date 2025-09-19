<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Users;

class UserController extends Controller
{
    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }
    public function showProfile() {
        $user = auth()->user();
        return view('users.profile', compact('user'));
}
    public function Updateprofile(Request $request, ) {
        $user = auth()->user();
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);
        $user->update($request->only('name', 'email'));
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
