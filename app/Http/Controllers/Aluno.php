<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

function show(){
 $alunos = [
     (Object)['nome' => 'Diogo', 'telefone' => '15991171709', 'email'=>'diogo@hotmail']
     (Object)['nome' => 'Gabi', 'telefone' => '15991171706', 'email'=>'gabizinho@hotmail']
 ];
    
  return view('aluno', compact'alunos');
}