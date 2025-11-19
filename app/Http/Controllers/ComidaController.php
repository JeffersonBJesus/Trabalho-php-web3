<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comida;


class ComidaController extends Controller
{
    /**
     * Salva uma nova comida no banco de dados.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function salvar (Request $request )
    {

        $validatedData = $request->validate([
            "nome" => "required|string|max:255",
            "ingredientes" => "required|string",
            "tempo_preparo_minutos" => "required|integer|min:1",
            "custo_estimado" => "required|numeric|min:0", 
            "eh_vegetariana" => "nullable|boolean" 
        ]);
        
        $validatedData['eh_vegetariana'] = $validatedData['eh_vegetariana'] ?? false;


        $comida = new Comida();
        $comida->fill($validatedData); 
        $comida->save();

        return view('CofirmacaoCadastro'); 
    }
}