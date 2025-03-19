<?php

namespace App\Http\Controllers\Conciliation;

use App\Http\Controllers\Controller;
use App\Models\Conciliation;
use App\Models\Flow;
use App\Models\User;
use Illuminate\Http\Request;

class ConciliationController extends Controller
{
    public function index(){
        $conciliations = Conciliation::all();
        return view('conciliation.index', compact('conciliations'));
    }
    
    /*public function create(){
        //$users = User::all();
        return view('conciliation.create');
    }*/

    public function store(Request $request){
        $flows = $flows = Flow::query()
        ->whereMonth('date', '=', $request->month)
        ->get();

        foreach($flows as $flow){
            $flow->closed = 1;
            $flow->save();
        }
        Conciliation::create($request->all());

        return redirect('/conciliation/filter');
    }

    public function delete($id){
        $conciliation = Conciliation::findOrFail($id);
        $conciliation->delete();
        return redirect('/conciliation/filter');
    }

    public function edit($id){
        $users = User::all();
        $conciliation = Conciliation::findOrFail($id);
        return view('conciliation.edit', compact('conciliation', 'users'));
    }

    public function update(Request $request){
        $conciliation = Conciliation::findOrFail($request->id);
        $conciliation->init = $request->init;
        $conciliation->finish = $request->finish;
        $conciliation->closing = $request->closing;
        $conciliation->user_id = $request->user_id;
        $conciliation->update();
        return redirect('/conciliation/filter');
    }

    public function filter(Request $request)
    {
        $filtro = $request->input('filtro');
        
        $conciliations = Conciliation::query()
            ->where('closing', 'like', "%$filtro%")
            ->get();
        
        return view('Conciliation.index', compact('conciliations'));
    }

}