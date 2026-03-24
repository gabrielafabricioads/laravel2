<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Principal extends Controller
{
    function principal(){
        echo 'Página Principal';
    }
    
    function soma(int $p1, int $p2){
        //  echo "$p1 + $p2 =" . ($p1 + $p2);
        // "para comentar é ctrl :"

        return view('somar', ['p1'=>$p1, 'p2'=>$p2]);
    }
    
    function produtos(){
        $produtos = [
           "produto 1" => 
         [
            "id"=1;
            
         ]
        ];

    }
}


