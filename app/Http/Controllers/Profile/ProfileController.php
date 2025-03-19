<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $profiles = Profile::all();
        return view('profile.index', compact('profiles'));
    }
    public function create(){
        return view('profile.create');
    }

    public function store(Request $request){
        Profile::create($request->all());
        return redirect('/profile/filter');
    }

    public function delete($id){
        $profile = Profile::findOrFail($id);
        $profile->delete();
        return redirect('/profile/filter');
    }
    public function edit($id){
        $profile = Profile::findOrFail($id);
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request){
        $profile = Profile::findOrFail($request->id);
        $profile->profile = $request->profile;
        $profile->update();
        return redirect('/profile/filter');
    }

    public function filter(Request $request)
    {
        $filtro = $request->input('filtro');
        
        $profiles = Profile::query()
            ->where('profile', 'like', "%$filtro%")
            ->get();
        
        return view('profile.index', compact('profiles'));
    }
    

}
