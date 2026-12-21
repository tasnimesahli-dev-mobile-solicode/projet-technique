<?php

namespace App\Http\Controllers;
use App\Services\CalculatriceService;

use Illuminate\Http\Request;

class CalculatriceController extends Controller
{
    public function index() {
        $calculatrice= new CalculatriceService();
        $x=10;
        $y=5;
        $resultat= $calculatrice->somme($x , $y);
        return view('/calculatrice' , [
            'x'=>$x,
            'y'=>$y,
            'resultat'=>$resultat
        ]);
    }
}
