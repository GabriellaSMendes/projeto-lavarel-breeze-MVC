<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;

class XmlController extends Controller
{
    public function gerarXml (){
        $dados = Animal::all();
        //print_r($dados);

        return response()->view('data-xml', ['registros'=> $dados])->header('Content-Type', 'application/xml');
    }
}
