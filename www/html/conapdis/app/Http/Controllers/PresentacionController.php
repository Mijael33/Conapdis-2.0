<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PresentacionController extends Controller
{
    /**
     * Muestra la página de presentación.
     */
    public function index()
    {
        return view('presentacion.index-2');
    }
}
