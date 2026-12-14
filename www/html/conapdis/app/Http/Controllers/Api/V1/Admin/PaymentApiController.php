<?php
namespace App\Http\Controllers\Api\V1\Admin;

use PDF;
use App\Models\Busine;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\PendingPayment;
use App\Models\TrainingRequest;
use App\Models\SanctioningTicket;
use App\Models\SingleRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;


class PaymentApiController extends Controller
{
    // Listar todos los pagos pendientes de una empresa
    public function pendingPayments($busine_id)
    {
        $payments = PendingPayment::with('payable')
            ->where('busine_id', $busine_id)
            ->get()
            ->filter(function ($payment) {
                if ($payment->payable_type === SanctioningTicket::class) {
                    $ticket = $payment->payable;
                    if (!$ticket) {
                        return false;
                    }

                    $ticketType = Str::lower((string) ($ticket->ticket_type ?? ''));
                    if ($ticketType === 'boleta 2') {
                        return Str::lower((string) ($ticket->status ?? '')) === 'approved';
                    }
                }

                return true;
            })
            ->values();
        return response()->json(['data' => $payments], Response::HTTP_OK);
    }

    // Listar todos los pagos (pendientes y pagados) de una empresa
    public function allPayments($busine_id)
    {
        $payments = PendingPayment::where('busine_id', $busine_id)
            ->get();
        return response()->json(['data' => $payments], Response::HTTP_OK);
    }

    // Marcar un pago como pagado

    /* public function pay(Request $request, $id)
    {
      
        $data = [
                    'banco_orig'       => $request->banco_orig,
                    'fecha_movimiento' => now()->toDateString(),
                    'hora_movimiento'  => now()->toDateString(),
                    'nro_referencia'   => $request->nro_referencia,
                    'phone_orig'       => $request->phone_orig,
                    'phone_dest'       => '+584265181924',
                    'status'           => 'pending',
                    'descripcion'      => $request->description,
                    'amount'           => $request->amount_payment,
                    'refpk'            => $request->nro_referencia
                ];

                

        $paymentSimulado = $this->addPaymentTest($data);

        if($paymentSimulado){

            $payment = PendingPayment::findOrFail($request->pending_payment_id);


        
            $existpayment = Payment::where('refpk',$request->nro_referencia)
                                    ->where('phone_orig', $request->phone_orig)
                                    ->where('amount', $request->amount_payment)
                                    ->first();

       
            if(!$existpayment){
                return response()->json(['message' => 'Pago no encontrado.', 'success' => false], Response::HTTP_NOT_FOUND);
            }

           

            if($existpayment){
                
                $updatepayment = Payment::find($existpayment->id);
                $updatepayment->banco_orig = $request->banco_orig;
                $updatepayment->bank_name = $request->bank_name;
                $updatepayment->status = 'paid';
                $updatepayment->payable_type = $request->payable_type;
                $updatepayment->payable_id = $request->payable_id;
                $updatepayment->module_id = $request->module_id;
                $updatepayment->nro_referencia = $request->nro_referencia;
                $updatepayment->phone_orig = $request->phone_orig;
                $updatepayment->save();
                if($payment->payable_type == 'App\\Models\\SingleRegistration'){
                    $this->sendMailRUN($payment);
                }
            
            }

            if($payment->payable_type == 'App\\Models\\TrainingRequest'){
                $updatetrainingrequest = TrainingRequest::findOrFail($request->payable_id);
                $updatetrainingrequest->payment_proccesed = 1; // Marcar como pago procesado
                $updatetrainingrequest->status = 'Aceptada'; // Cambiar el estado
                $updatetrainingrequest->save();
            }else if($payment->payable_type == 'App\\Models\\SanctioningTicket'){
                $updatesanctioningticket = SanctioningTicket::findOrFail($request->payable_id);
                $updatesanctioningticket->status = 'paid'; // Cambiar el estado
                $updatesanctioningticket->save();
            }

          
            $payment->status = 'paid';
            $payment->save();

            return response()->json(['message' => 'Pago realizado con Éxito.', 'success' => true], Response::HTTP_OK);
        }else{
            return response()->json(['message' => 'No nay comunicación con el Banco.', 'success' => false], Response::HTTP_NOT_FOUND);
        }
    } */
  
    public function pay(Request $request, $id)
    {
        // Simulación de proceso con Bancamiga
        $data = [
            'banco_orig'       => $request->banco_orig,
            'fecha_movimiento' => now()->toDateString(),
            'hora_movimiento'  => now()->toDateString(),
            'nro_referencia'   => $request->nro_referencia,
            'phone_orig'       => $request->phone_orig,
            'phone_dest'       => '+584265181924',
            'status'           => 'pending',
            'descripcion'      => $request->description,
            'amount'           => $request->amount_payment,
            'refpk'            => $request->nro_referencia
        ];

        $paymentSimulado = $this->addPaymentTest($data);
        $veces_restantes = 0; // se inicializa en 0 y fuera del contexto donde se usa para que este disponible en todo el archivo
        $restante = 0; // se inicializa en cero para siempre validar que el valor sea diferente de 0

        if($paymentSimulado){
            $payment = PendingPayment::findOrFail($request->pending_payment_id);
            $existpayment = Payment::where('refpk',$request->nro_referencia)
                ->where('phone_orig', $request->phone_orig)
                //->where('amount', $request->amount_payment)
                ->first();
               
            if(!$existpayment){
                return response()->json(['message' => 'Pago no encontrado.', 'success' => false], Response::HTTP_NOT_FOUND);
            }

            // Lógica para pagos parciales y cálculo de remaining_times
            $mmv = $request->mmv; // Valor de la moneda de mayor valor (debe venir del request o calcularse)
            $original_times = $payment->amount; // cantidad de veces original
            $total_a_pagar = $original_times * $mmv;
            $restante = $existpayment->amount - $total_a_pagar;
           

            if($restante != 0){
                $veces_restantes = $mmv > 0 ? ceil($restante / $mmv) : 0;
                $payment->remaining_times = $veces_restantes > 0 ? $veces_restantes : 0;
                $payment->save();
            }
          /* Nota : se comenta la logica para el caso donde pagan parcialmente */
            //Actualizar el pago
            $updatepayment = Payment::find($existpayment->id);
            $updatepayment->banco_orig = $request->banco_orig;
            $updatepayment->bank_name = $request->bank_name;
            $updatepayment->status = /* ($veces_restantes > 0) ? 'partial' : */ 'paid';
            $updatepayment->payable_type = $request->payable_type;
            $updatepayment->payable_id = $request->payable_id;
            $updatepayment->module_id = $request->module_id;
            $updatepayment->nro_referencia = $request->nro_referencia;
            $updatepayment->phone_orig = $request->phone_orig;
            $updatepayment->remaining_amount = 0/* ceil($restante * 100) / 100 */;
            $updatepayment->save();

            if($payment->payable_type == 'App\\Models\\SingleRegistration'){
                $this->sendMailRUN($payment);
            }

            if($payment->payable_type == 'App\\Models\\TrainingRequest'){
                $updatetrainingrequest = TrainingRequest::findOrFail($request->payable_id);
                $updatetrainingrequest->payment_proccesed = ($veces_restantes > 0) ? 0 : 1; // Marcar como pago procesado
                $updatetrainingrequest->status = 'Aceptada'; // Cambiar el estado
                $updatetrainingrequest->save();
            }else if($payment->payable_type == 'App\\Models\\SanctioningTicket'){
                $updatesanctioningticket = SanctioningTicket::findOrFail($request->payable_id);
                $updatesanctioningticket->status = 'paid'; // Cambiar el estado
                $updatesanctioningticket->save();
            }

            // Actualizar el estado del pago pendiente
            $payment->status = /* ($veces_restantes > 0) ? 'partial' : */ 'paid';
            $payment->save();

            return response()->json(['message' => 'Pago realizado con Éxito.', 'success' => true], Response::HTTP_OK);
        }else{
            return response()->json(['message' => 'No hay comunicación con el Banco.', 'success' => false], Response::HTTP_NOT_FOUND);
        }
    }

    private function addPaymentTest($data)
    {
        $payment = Payment::firstOrCreate(
                ['refpk' => $data['refpk']],
                [
                    'banco_orig'       => $data['banco_orig'],
                    'fecha_movimiento' => $data['fecha_movimiento'],
                    'hora_movimiento'  => $data['hora_movimiento'],
                    'nro_referencia'   => $data['nro_referencia'],
                    'phone_orig'       => $data['phone_orig'],
                    'phone_dest'       => $data['phone_dest'],
                    'status'           => $data['status'],
                    'descripcion'      => $data['descripcion'],
                    'amount'           => $data['amount'],
                ]
            );

            return $payment;
    }

    private function sendMailRUN($request)
    {
        $data = Busine::with(['state', 'municipality', 'parishe'])->find($request->busine_id);
        $data['busine'] = $data;
        // Enviar el correo electrónico con el PDF de la boleta adjunto a la empresa
        $pdf = Pdf::loadView('admin.mail.certificado_RUN', compact('data'))->output();

        Mail::send('admin.mail.bodyemailcertificado', compact('data'), function ($message) use ($pdf,$data) {
            $message->to($data['busine']->correo_electronico_representante_legal)->subject('CERTIFICADO RUN');
            $message->attachData($pdf, 'Certificado.pdf', ['mime' => 'application/pdf']);
        });
        //end codigo de envio de correo electronico a la empresa
    }

    // Crear un nuevo registro de pago pendiente
    public function store(Request $request)
    {
        $payment = PendingPayment::create($request->all());
        return response()->json(['data' => $payment], Response::HTTP_CREATED);
    }

    // Consultar un pago específico
    public function show($id)
    {
        $payment = PendingPayment::findOrFail($id);
        return response()->json(['data' => $payment], Response::HTTP_OK);
    }

    // Eliminar un registro de pago
    public function destroy($id)
    {
        $payment = PendingPayment::findOrFail($id);
        $payment->delete();
        return response()->json(['message' => 'Registro eliminado'], Response::HTTP_OK);
    }

    // Estado del Registro Único (bloqueo de navegación): true si hay un SingleRegistration pendiente
    public function registrationStatus($busine_id)
    {
        $hasPendingRegistration = PendingPayment::where('busine_id', $busine_id)
            ->where('payable_type', SingleRegistration::class)
            ->whereIn('status', ['pending'])
            ->exists();

        return response()->json(['pending' => $hasPendingRegistration], Response::HTTP_OK);
    }
}
