<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\BcvHelper;

class BcvController extends Controller
{
    // Muestra formulario para probar desde web
    public function showCurrencyForm()
    {
        return view('bcv.currency');
    }

    // Procesa el formulario y muestra el valor
    public function getCurrencyValue(Request $request)
    {
        $currency = $request->input('currency');
        
        $value = \App\Helpers\BcvHelper::getCurrencyRate($currency);
       
        return view('bcv.currency', compact('currency', 'value'));
    }

    // Endpoint API para obtener valor de moneda
    public function apiCurrencyValue(Request $request)
    {
        $currency = $request->query('currency');
        $value = \App\Helpers\BcvHelper::getCurrencyRate($currency);
        return response()->json([
            'currency' => $currency,
            'value' => $value,
        ]);
    }
}
