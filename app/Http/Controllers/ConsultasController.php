<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soldier;

class ConsultasController extends Controller
{
    //punto 2.1
    public function verServicios(){
        $soldado = Soldier::find(1);
        return $soldado->services;
    }

    //punto 2.2
    public function verArmycorps(){
        $soldado = Soldier::find(1);
        return $soldado->Armycorp;
    }

    public function verQuarter(){
        $soldado = Soldier::find(1);
        return $soldado->quarter;
    }

    public function verCompany(){
        $soldado = Soldier::find(1);
        return $soldado->company;
    }

    public function verSoldados(){
        return Soldier::all();
    }

    //consulta anidada

    public function consultaAnidada(){
        $soldado = Soldier::with([
            'armycorp',
            'quarter',
            'company',
            'services'
            ])->find(1);

            return '<pre>' . json_encode($soldado, JSON_PRETTY_PRINT) . '</PRE>';
    }
}
