<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Flow\FlowController;
use App\Models\Flow;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){

        $entradas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->selectRaw('MONTH(date) month, sum(cash) cash')
        ->groupBy('month')
        ->where('category_id', '=', '1')->get()->toArray();

        $saidas = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->selectRaw('MONTH(date) month, sum(cash) cash')
        ->groupBy('month')
        ->where('category_id', '=', '2')->get()->toArray();
/*
        foreach($entradas as $entrada){
            $receitas[] = $entrada->cash;
        }

        foreach($saidas as $saida){
            $despesas[] = ['mes'=>$saida->month, 'valor'=>$saida->cash];
        }
*/


        for($i = 1; $i <= 12; $i++){
            //$receitas[] = ['mes'=>$i, 'valor'=>0];
            $receitas[] = 0;
        }

        for($i = 0; $i < count($entradas); $i++){
            $receitas[($entradas[$i]->month - 1)] = $entradas[$i]->cash;
        }

        for($i = 1; $i <= 12; $i++){
            //$despesas[] = ['mes'=>$i, 'valor'=>0];
            $despesas[] = 0;
        }
        
        for($i = 0; $i < count($saidas); $i++){
            $despesas[($saidas[$i]->month - 1)] = $saidas[$i]->cash;
        }

        //DADOS DO GRAFICO DE LINE
        $entradasLine = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->selectRaw('MONTH(date) month, sum(cash) cash')
        ->groupBy('month')
        ->where('category_id', '=', '1')
        ->where('types.objective','=','1')
        ->get()->toArray();
    

        for($i = 1; $i <= 12; $i++){
            $receitasLine[] = ['mes'=>$i, 'valor'=>0];
        }

        for($i = 0; $i < count($entradasLine); $i++){
            $receitasLine[($entradasLine[$i]->month - 1)] = $entradasLine[$i]->cash;
        }


        //DADOS DO GRAFICO LINE/DIA
        $month = date('m');
        //dd($month);
        $entradasDAY = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->selectRaw('DAY(date) day, sum(cash) cash')
        ->whereMonth('date', '=', $month)
        ->groupBy('day')
        ->where('category_id', '=', '1')
        ->get()
        ->toArray();

        $saidasDAY = DB::table('categories')
        ->join('types', 'categories.id', '=', 'types.category_id')
        ->join('flows','types.id', '=', 'flows.type_id')
        ->selectRaw('DAY(date) day, sum(cash) cash')
        ->whereMonth('date', '=', $month)
        ->groupBy('day')
        ->where('category_id', '=', '2')
        ->get()
        ->toArray();

        for($i = 1; $i <= 31; $i++){
            $receitasDAY[] = ['dia'=>$i, 'valor'=>0];
        }

        for($i = 0; $i < count($entradasDAY); $i++){       
            $dA = ($entradasDAY[$i]->day);
            $receitasDAY[($entradasDAY[$i]->day - 1)]['dia'] = $dA;
            $receitasDAY[($entradasDAY[$i]->day - 1)]['valor'] = $entradasDAY[$i]->cash;
        }





        for($i = 1; $i <= 31; $i++){
            $despesasDAY[] = ['dia'=>$i, 'valor'=>0];
        }     
        
        for($i = 0; $i < count($saidasDAY); $i++){       
            $dA = ($saidasDAY[$i]->day);
            $despesasDAY[($saidasDAY[$i]->day - 1)]['dia'] = $dA;
            $despesasDAY[($saidasDAY[$i]->day - 1)]['valor'] = $saidasDAY[$i]->cash;
        }
        
        
        return view('dashboard', compact('receitas', 'despesas', 'receitasLine', 'receitasDAY', 'despesasDAY'));
    }
}
