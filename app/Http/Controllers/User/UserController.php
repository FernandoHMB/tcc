<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return view('user.index', compact('users'));
    }
    public function create(){
        return view('user.create');
    }

    public function store(Request $request){
        User::create($request->all());
        return redirect('/users');
    }
    public function delete($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('/users');
    }
    public function edit($id){
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request){
        $user = User::findOrFail($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;

        $user->update();
        return redirect('/users');
    }
}
