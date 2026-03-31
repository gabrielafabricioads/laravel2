<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

function show(){
    $componente = [
        (Object)['nome' => 'PW', 'horário' => '13:10 às 14:50']
        (Object)['nome' => 'PAM', 'horário' => '16:50 Às 18:30']
    ];
       
     return view('componente', compact'componentes');
   }