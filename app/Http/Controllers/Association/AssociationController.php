<?php

namespace App\Http\Controllers\Association;

use App\Http\Controllers\Controller;
use App\Models\Association;
use App\Models\User;
use Illuminate\Http\Request;

class AssociationController extends Controller
{
    public function index(){
        $associations = Association::all();
        return view('association.index', compact('associations'));
    }
    public function create(){
        $users = User::all();
        return view('association.create', compact('users'));
    }

    public function store(Request $request){
        Association::create($request->all());
        return redirect('/association/filter');
    }

    public function delete($id){
        $association = Association::findOrFail($id);
        $association->delete();
        return redirect('/association/filter');
    }

    public function edit($id){
        $users = User::all();
        $association = Association::findOrFail($id);
        return view('association.edit', compact('association', 'users'));
    }

    public function update(Request $request){
        $association = Association::findOrFail($request->id);
        $association->description = $request->description;
        $association->acronym = $request->acronym;
        $association->user_id = $request-> user_id;
        $association->update();
        return redirect('/association/filter');
    }

    public function filter(Request $request)
    {
        $filtro = $request->input('filtro');
        
        $associations = Association::query()
            ->where('description', 'like', "%$filtro%")
            ->get();
        
        return view('Association.index', compact('associations'));
    }
}
