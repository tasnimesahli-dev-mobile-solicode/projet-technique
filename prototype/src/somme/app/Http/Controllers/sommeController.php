<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class sommeController extends Controller
{
    public function index($x , $y) {
    $somme= $x + $y;
    return view('somme' ,[
        'x'=>$x,
        'y'=>$y,
        'somme'=>$somme
    ]);
    }
}
