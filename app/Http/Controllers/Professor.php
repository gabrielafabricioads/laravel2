<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

function show(){
    $alunos = [
        (Object)['nome' => 'Diogo', 'telefone' => '15991171709']
        (Object)['nome' => 'Gabi', 'telefone' => '15991171706']


    ];
       
     return view('professor', compact'professores');
   }
