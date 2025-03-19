<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('category.index', compact('categories'));
    }
    public function create(){
        return view('category.create');
    }

    public function store(Request $request){
        Category::create($request->all());
        return redirect('/category/filter');
    }

    public function delete($id){
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect('/category/filter');
    }

    public function edit($id){
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    public function update(Request $request){
        $category = Category::findOrFail($request->id);
        $category->description = $request->description;
        $category->update();
        return redirect('/category/filter');
    }

    public function filter(Request $request)
    {
        $filtro = $request->input('filtro');
        
        $categories = Category::query()
            ->where('description', 'like', "%$filtro%")
            ->get();
        
        return view('Category.index', compact('categories'));
    }
}
