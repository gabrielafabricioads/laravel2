<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aluno extends Model
{    
    //mapeamento de objeto relacional 
    protected $table = 'aluno';
    protected $fillable = ['nome', 'email'];
    use HasFactory;
}
