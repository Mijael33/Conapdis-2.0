<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\Module;
use App\Models\Modulo;
use App\Models\Payment;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyPaymentRequest;

class PaymentController extends Controller
{
    protected $_table = "payments";
    protected $_module = "admin/payments";
    protected $_model = Payment::class;
    protected $_title = "Pagos";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            //$query = Payment::with(['module','payable'])->select(sprintf('%s.*', (new Payment)->table));
            
            $paginate = Paginate::get($this->_model, $request, $this->_table, ['module','payable']);
            /* return response()->json($paginate); */
            // Ajusta según la clave de los datos (aaData o data)
            $dataKey = isset($paginate['aaData']) ? 'aaData' : 'data';

            foreach ($paginate[$dataKey] as &$item) {
                $item['payable_type_simple'] = isset($item['payable_type']) && $item['payable_type']
                    ? class_basename($item['payable_type'])
                    : null;
            }
        
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('payment_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $modules = Modulo::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.payments.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Validación extendida para pagos móviles
        $request->validate([
            'amount' => 'required|numeric',
            'concept' => 'required|string',
            'payable_id' => 'required|integer',
            'payable_type' => 'required|string',
            'module_id' => 'nullable|integer',
            'phone' => 'nullable|string',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'email' => 'nullable|email',
            'bank_name' => 'nullable|string',
            'method_payment' => 'nullable|string',
            'reference' => 'nullable|string',
            // Campos de pago móvil
            'banco_orig' => 'nullable|string',
            'fecha_movimiento' => 'nullable|date',
            'hora_movimiento' => 'nullable',
            'nro_referencia' => 'nullable|string',
            'phone_orig' => 'nullable|string',
            'phone_dest' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'refpk' => 'nullable|string',
        ]);

        // Crear el pago con todos los campos
        $payment = Payment::create($request->all() + [
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'payment' => $payment
        ]);
    }

    public function edit(Payment $payment)
    {
        abort_if(Gate::denies('payment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $modules = Module::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $payment->load('module');

        return view('admin.payments.edit', compact('modules', 'payment'));
    }

    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        $payment->update($request->all());

        return redirect()->route('admin.payments.index');
    }

    public function show(Payment $payment)
    {
        //abort_if(Gate::denies('payment_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $payment->load('module');

        return view('admin.payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        //abort_if(Gate::denies('payment_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $payment->delete();

        return back();
    }

    public function massDestroy(Request $request)
    {
        $payments = Payment::find(request('ids'));

        foreach ($payments as $payment) {
            $payment->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function acceptPayment(Payment $payment)
    {
        //abort_if(Gate::denies('payment_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $payment->update(['status' => 'paid']);

        return response()->json([
            'success' => true,
            'payment' => $payment
        ]);
    }
} 