<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comida;

class XMLController extends Controller
{
    public function gerarXML(){
        $dados = Comida::all();
        
        return response()->view('data-xml', ['registro' => $dados])->header('Content-Type', 'application/xml');
    }
}
