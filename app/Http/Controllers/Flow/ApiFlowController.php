<?php

namespace App\Http\Controllers\Flow;

use App\Http\Controllers\Controller;
use App\Models\Flow;
use Illuminate\Http\Request;

class ApiFlowController extends Controller
{
    public function index(){
        $flows=Flow::all();
        $total=FlowController::saldo();
        $data=[
            "saldo"=>$total['total'],
            "receita"=>$total['receita'],
            "despesa"=>$total['despesa'],
            "flows"=>$flows
        ];
        return json_encode($data);
    }
}
