<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TestWebhookController extends Controller
{
    public function index()
    {
        return view('test-webhook');
    }

    public function testWebhook(Request $request)
    {
        $url = config('app.url') . '/bancamiga/payment-webhook';
        $token = config('bancamiga.webhook_token');

        $payload = [
            'BancoOrig' => $request->input('banco_orig', '0172'),
            'FechaMovimiento' => $request->input('fecha_movimiento', now()->toDateString()),
            'HoraMovimiento' => $request->input('hora_movimiento', now()->format('H:i:s')),
            'NroReferencia' => $request->input('nro_referencia', '018219'),
            'PhoneOrig' => $request->input('phone_orig', '584240000000'),
            'PhoneDest' => $request->input('phone_dest', '584240000000'),
            'Status' => $request->input('status', '000'),
            'Descripcion' => $request->input('descripcion', 'pago'),
            'Amount' => $request->input('amount', '5.64'),
            'Refpk' => $request->input('refpk', '202507250172584240000000018219'),
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        return response()->json([
            'url' => $url,
            'status' => $response->status(),
            'response' => $response->json(),
            'payload' => $payload,
            'success' => $response->successful()
        ]);
    }
}
