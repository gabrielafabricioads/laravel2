<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

function show(){
    $cursos = [
        (Object)['nome' => 'DS', 'horário' => '14:00 às 14:50']
        (Object)['nome' => 'Adm', 'horário' => '14:50 às 15:40']
    ];
       
     return view('cursos', compact'curso');
   }