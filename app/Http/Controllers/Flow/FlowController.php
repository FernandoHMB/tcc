<?php

namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Conciliation;
use App\Models\Flow;
use App\Models\User;
use App\Models\Type;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class FlowController extends Controller
{
    
    public function index(Request $request,$filterType){
    
        $flows = Flow::all();
        $total=$this->saldo();
        $totalparcial = 0;
        $month = 1;
        $entrada=0;
        $saida=0;

      

    return view('flow.index', compact('flows', 'filterType', 'total', 'totalparcial', 'month', 'entrada', 'saida'));
    

}

 


    public function create(){
        $users = User::all();
        $types = Type::all();
        return view('flow.create', compact('users'), compact('types'));
    }
    
    public function store(Request $request){
        
        $flow = new Flow();
        $flow->description = $request->description;
        $flow->cash = $request->cash;
        $flow->date = $request->date;
        $flow->user_id = auth()->user()->id;
        $flow->type_id = $request->type_id;

        $request->validate(['path' => 'required|mimes:png,jpg,pdf, xml|max:5092']);

        $filename = 'FILE_'.time().'.'. $request->file('path')->getClientOriginalExtension();
        $request->file('path')->move(public_path('uploads'),$filename);

        $flow->path = $filename;
        $flow->save();
        return redirect('/flows/7');
    }
    public function delete($id){
        $flow = Flow::findOrFail($id);
        $flow->delete();
        File::delete(public_path('uploads/'.$flow->path));
        return redirect('/flows/7');
    }
    public function edit($id){
        $users = User::all();
        $types = Type::all();
        $flow = Flow::findOrFail($id);
        return view('flow.edit', compact('flow', 'users', 'types'));
    }

    public function update(Request $request){
        $flow = Flow::findOrFail($request->id);
        $flow->description = $request->description;
        $flow->cash = $request->cash;
        $flow->date = $request->date;
        $flow->user_id = $request->user_id;
        $flow->type_id = $request->type_id;
        $flow->path = $request->path;
        $request->validate(['path' => 'required|mimes:png,jpg,pdf, xml|max:5092']);
        $filename = 'FILE_'.time().'.'. $request->file('path')->getClientOriginalExtension();
        $request->file('path')->move(public_path('uploads'),$filename);
        $flow->path = $filename;
        $flow->save();
        $flow->update();
        return redirect('/flows/7');
    }

    public function filter(Request $request, $filterType)
    {
        $filtro = $request->input('filtro');
        $flows = [];
        $month = 1;
        if($filterType == 1){
            $flows = Flow::query()
            ->where('id', 'like', "%$filtro%")
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.id', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.id', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;
            
        }else if($filterType == 2){
            $flows = Flow::query()
            ->where('cash', 'like', "%$filtro%")
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.cash', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.cash', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;
        }else if($filterType == 3){
            $flows = Flow::query()
            ->where('date', 'like', "%$filtro%")
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.date', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.date', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;
        }else if($filterType == 4){
            $flows = Flow::query()
            ->where('description', 'like', "%$filtro%")
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.description', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.description', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;

        }else if($filterType == 5){
            $users = User::query()
            ->where('name', 'like', "%$filtro%")
            ->pluck('id');
    
            $flows = Flow::whereIn('user_id', $users)
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.user_id', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('flows.user_id', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;
        }else if($filterType == 6){
            $types = Type::query()
            ->where('description', 'like', "%$filtro%")
            ->pluck('id');
    
            $flows = Flow::whereIn('type_id', $types)
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('types.description', 'like', "%$filtro%")
            ->where('category_id', '=', '1')->sum('cash');

            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->where('types.description', 'like', "%$filtro%")
            ->where('category_id', '=', '2')->sum('cash');

            $totalparcial = $receitas-$despesas;
        }else if($filterType == 7){
            $flows = Flow::query()
            ->whereMonth('date', '=', $request->month)
            ->get();

            $receitas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->whereMonth('date', '=', $request->month)
            ->where('category_id', '=', '1')->sum('cash');
    
            
            $despesas = DB::table('categories')
            ->join('types', 'categories.id', '=', 'types.category_id')
            ->join('flows','types.id', '=', 'flows.type_id')
            ->whereMonth('date', '=', $request->month)
            ->where('category_id', '=', '2')->sum('cash');

            $month = $request->month;
            $totalparcial = $receitas-$despesas;
        }
        $total=$this->saldo();
        return view('flow.index', compact('flows', 'filterType','total', 'totalparcial','month'));
    }

    public function report(Request $request){
        $flows = Flow::all();

        return view('flow.report', compact('flows'));
    }

    public static function saldo(){
        $receitas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')->where('category_id', '=', '1')->sum('cash');

        
        $despesas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')->where('category_id', '=', '2')->sum('cash');

        $data = [
            'despesa' => $despesas,
            'receita' => $receitas,
            'total' => ($receitas-$despesas),
        ];

        
      return ($data);
    }

    public function closing($month){
        $date = Carbon::now()->format('Y-m-d');
        
        $saldo_inicial = 0;
        $conciliation = Conciliation::all()->last();
        if($conciliation != null){
            $saldo_inicial = $conciliation->finish ;
        }

        $receitas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->whereMonth('date', '=', $month)
        ->where('category_id', '=', '1')->sum('cash');

        
        $despesas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->whereMonth('date', '=', $month)
        ->where('category_id', '=', '2')->sum('cash');

        $saldo_final = $receitas-$despesas;

        $user_id = auth()->user()->id;

        
        return view('flow.closing', compact('date', 'saldo_inicial', 'saldo_final', 'user_id', 'month'));
    }

    public function grafico()
{
    $entradas = Flow::query()
        ->where('category_id', 1) // Filtrar apenas as entradas
        ->select(DB::raw('MONTH(date) as month'), DB::raw('SUM(cash) as total'))
        ->groupBy(DB::raw('MONTH(date)'))
        ->pluck('total', 'month')
        ->toArray();

    $saidas = Flow::query()
        ->where('category_id', 2) // Filtrar apenas as saídas
        ->select(DB::raw('MONTH(date) as month'), DB::raw('SUM(cash) as total'))
        ->groupBy(DB::raw('MONTH(date)'))
        ->pluck('total', 'month')
        ->toArray();

    // Preencher os valores de entrada e saída para cada mês
    $entrada = [];
    $saida = [];
    for ($i = 1; $i <= 12; $i++) {
        $entrada[] = isset($entradas[$i]) ? $entradas[$i] : 0;
        $saida[] = isset($saidas[$i]) ? $saidas[$i] : 0;
    }

    return view('dashboard')
        ->with('entrada', $entrada)
        ->with('saida', $saida);
}








    
}

