<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;

class CadastrarController extends Controller
{
    // Regra de negócio: validar e persistir dados 
    public function salvar(Request $request)
    {
        $request->validate(
            [
                "nome_comum" => "required|string|min:3|max:50",
                "nome_cientifico" => "required|string|min:3|max:100",
                "expectativa_vida" => "required|integer|min:1|max:200",
                "peso_medio" => "required|decimal:2",
                "domestico" => "required|boolean"
            ],
            [
                "nome_comum.required" => "O campo 'Nome comum' deve ser preenchido.",
                "nome_comum.min" => "O campo 'Nome comum' deve ter no mínimo 3 caracteres.",
                "nome_comum.max" => "O campo 'Nome comum' deve ter no máximo 50 caracteres.",

                "nome_cientifico.required" => "O campo 'Nome científico' deve ser preenchido.",
                "nome_cientifico.min" => "O campo 'Nome científico' deve ter no mínimo 3 caracteres.",
                "nome_cientifico.max" => "O campo 'Nome científico' deve ter no máximo 100 caracteres.",

                "expectativa_vida.required" => "O campo 'Expectativa de vida' deve ser preenchido.",
                "expectativa_vida.integer" => "O campo 'Expectativa de vida' deve ser um número inteiro.",
                "expectativa_vida.min" => "A expectativa de vida deve ser maior que 0.",
                "expectativa_vida.max" => "A expectativa de vida é muito alta para um animal.",

                "peso_medio.required" => "O campo 'Peso médio' deve ser preenchido.",
                "peso_medio.numeric" => "O campo 'Peso médio' deve ser numérico.",
                "peso_medio.min" => "O peso médio deve ser maior ou igual a 0.",
                "peso_medio.max" => "O peso médio informado é muito alto.",

                "domestico.required" => "O campo 'Doméstico' deve ter uma seleção.",
                "domestico.boolean" => "O valor do campo 'Doméstico' deve ser verdadeiro ou falso.",

            ]
        );
        $animal = new Animal();
        $animal->fill($request->all());
        $animal->save();
        //dd($request);
        return view('cadastrosalvo');
    }
}
