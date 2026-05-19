<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlunoController extends Controller
{
    function index(){
        return view('aluno.index');
    }

    function create(Request $dados){
        dd($dados->all());
    }

    function list(){}

    function update(){}

    function delete(){}
    

    
}


