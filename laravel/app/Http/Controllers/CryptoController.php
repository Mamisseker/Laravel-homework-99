<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CryptoController extends Controller
{
    public function check(Request $request)
    {
        try {
            $response = Http::post('https://api.binance.test/invalid-endpoint');

            if ($response->failed()) {
                return response()->json([
                    'error' => 'Сервер биржи временно недоступен',
                ], 503);
            }

            return response()->json($response->json());
        } catch (ConnectionException $e) {
            return response()->json([
                'error' => 'Сервер биржи временно недоступен',
            ], 503);
        }
    }
}
