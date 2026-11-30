<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConversionController extends Controller
{
    private const EXCHANGE_RATE = 950; //constante para definir 1 dolar = 950 clp

    public function exchangeRate()
    {
        return response()->json([
            "moneda_origen" => "CLP",
            "moneda_destino" => "USD",
            "Cambio" => self::EXCHANGE_RATE,
            "Descripcion" => "1 USD equivale a 950 CLP",
        ]);

    }


    public function convertir(Request $request)
    {
        $datos = $request->validate([
            'monto' => 'required|numeric|integer|gt:0|lte:100000000', //requerido un valor, numero, mayor a 0 y menor q 10000

        ],
        [
            'monto.required' => "Se necesita un monto obligatrio",
            'monto.numeric' => "El monto debe ser un numero",
            'monto.gt' => "El monto debe ser mayor que cero",
            'monto.lte' => "El monto debe ser menor que 100.000.000",
            'monto.integer' => "El monto debe ser un número entero"
        ]
        );

        $usd = round($datos['monto'] / self::EXCHANGE_RATE, 2); #round para redondear y el 2 para la cant de decimales

        return response()->json([
            'monto clp' => $datos['monto'],
            'monto usd' => $usd,
            'tasa de cambio' => self::EXCHANGE_RATE,
        ]);

    }
    
}
