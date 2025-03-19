<?php

namespace App\Http\Controllers\Type;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index(Request $request,$filterType){
        $types = Type::all();
        return view('type.index', compact('types','filterType'));
    }
    public function create(){
        $categories = Category::all();
        return view('type.create', compact('categories'));
    }

    public function store(Request $request){
        if($request->objective=="on"){
            $request['objective']=1;
        }else{
            $request['objective']=0;
        }
        Type::create($request->all());
        return redirect('/types/1');
    }
    public function delete($id){
        $type = Type::findOrFail($id);
        $type->delete();
        return redirect('/types/1');
    }
    public function edit($id){
        $categories = Category::all();
        $type = Type::findOrFail($id);
        return view('type.edit', compact('type', 'categories'));
    }

    public function update(Request $request){
        $type = Type::findOrFail($request->id);
        $type->description = $request->description;
        $type->category_id = $request->category_id;
        if($request->objective=="on"){
            $request['objective']=1;
            
        }else{
            $request['objective']=0;
        }
        $type->objective = $request->objective;
        $type->update();
        return redirect('/types/1');
    }

    public function filter(Request $request, $filterType)
    {
        $filtro = $request->input('filtro');
        $types = [];
        if($filterType == 1){
            $types = Type::query()
            ->where('id', 'like', "%$filtro%")
            ->get();
        }else if($filterType == 2){
            $types = Type::query()
            ->where('description', 'like', "%$filtro%")
            ->get();
        }else if($filterType == 3){
            $types = Type::query()
            ->where('objective', 'like', "%$filtro%")
            ->get();
        }else if($filterType == 4){
            $types = Type::query()
            ->where('category_id', 'like', "%$filtro%")
            ->get();

            $categories = Category::query()
            ->where('description', 'like', "%$filtro%")
            ->pluck('id');
    
            $types = Type::whereIn('category_id', $categories)
            ->get();
        }
        return view('type.index', compact('types', 'filterType'));
    }
}
