<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ExchangeController extends Controller
{
    
    private const EXCHANGE_RATE = 950;


    public function exchangeRate(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'exchange_rate' => self::EXCHANGE_RATE,
            'base_currency' => 'CLP',
            'target_currency' => 'USD'
        ], 200);
    }

    
    public function convert(Request $request): JsonResponse
    {

        $validator = Validator::make($request->all(), [
            'amount' => [
                'bail',
                'required',
                'numeric',
                'gt:0',
                'integer',
                'max:100000000'
            ]
        ], [
            'amount.required' => 'El campo amount es obligatorio.',
            'amount.numeric' => 'El monto debe ser numérico.',
            'amount.gt' => 'El monto debe ser mayor a cero.',
            'amount.integer' => 'El monto debe corresponder a un número entero de pesos chilenos.',
            'amount.max' => 'El monto no puede superar los $100.000.000 CLP.'
        ]);

    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first('amount')
            ], 422);
        }

        
        $amountClp = (int) $validator->validated()['amount'];

        
        $amountUsd = round(
            $amountClp / self::EXCHANGE_RATE,
            2
        );

    
        return response()->json([
            'success' => true,
            'amount_clp' => $amountClp,
            'amount_usd' => $amountUsd,
            'exchange_rate' => self::EXCHANGE_RATE
        ], 200);
    }
}
