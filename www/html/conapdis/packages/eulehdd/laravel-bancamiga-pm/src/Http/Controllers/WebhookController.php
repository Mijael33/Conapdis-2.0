<?php

namespace Eulehdd\Bancamiga\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            Log::info('Webhook Bancamiga iniciado', [
                'headers' => $request->headers->all(),
                'data' => $request->all()
            ]);

            $expectedToken = 'Bearer ' . config('bancamiga.webhook_token');
            $incomingToken = $request->header('Authorization');

            Log::info('Verificación de token', [
                'expected' => $expectedToken,
                'incoming' => $incomingToken,
                'match' => $incomingToken === $expectedToken
            ]);

            if ($incomingToken !== $expectedToken) {
                Log::warning('Token no autorizado', [
                    'expected' => $expectedToken,
                    'incoming' => $incomingToken
                ]);
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $data = $request->all();
            Log::info('Datos recibidos del webhook', $data);

            // Guardar el pago móvil si no existe aún (por Refpk)
            $payment = Payment::firstOrCreate(
                ['refpk' => $data['Refpk']],
                [
                    'banco_orig'       => $data['BancoOrig'],
                    'fecha_movimiento' => $data['FechaMovimiento'],
                    'hora_movimiento'  => $data['HoraMovimiento'],
                    'nro_referencia'   => $data['NroReferencia'],
                    'phone_orig'       => $data['PhoneOrig'],
                    'phone_dest'       => $data['PhoneDest'],
                    'status'           => $data['Status'],
                    'descripcion'      => $data['Descripcion'],
                    'amount'           => $data['Amount'],
                ]
            );

            Log::info('Pago procesado exitosamente', [
                'payment_id' => $payment->id,
                'refpk' => $payment->refpk
            ]);

            // Confirmar recepción al banco
            return response()->json([
                'Code' => 200,
                'Refpk' => $payment->refpk
            ]);

        } catch (\Exception $e) {
            Log::error('Error en webhook Bancamiga', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Internal Server Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
