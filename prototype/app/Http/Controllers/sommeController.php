<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class sommeController extends Controller
{
    public function index($x , $y) :View{
        $somme= $x + $y;
        return View('somme' , [
            'x' => $x,
            'y' => $y,
            'somme' => $somme
        ]);
    }
}
