<?php

namespace App\Http\Controllers;

class SommeController extends Controller
{
    public function index($x, $y)
    {
        $somme = $x + $y;

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'somme' => $somme
        ]);
    }
}