<?php

namespace App\Http\Controllers\Type;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class ApiTypeController extends Controller
{
    public function index(){
        $types=Type::all();
        return json_encode($types);
    }
}
