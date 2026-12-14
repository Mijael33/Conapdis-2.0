<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\Gestion\GfBalance;
use App\Http\Controllers\Controller;

class InterviewBalancesController extends Controller
{
    protected $_table = "gf_balances";
    protected $_module = "admin/gestion/familia/balance";
    protected $_model = GfBalance::class;


    public function __construct()
    {
        parent::__construct();
    }

    public function getData(Request $request)
    {
        
        $paginate = Paginate::get($this->_model, $request, $this->_table, null, function ($query) use($request){
                                        return $query->where('gf_socioeconomic_id', $request->gf_socioeconomic_id);
                                    }, true
                                );

        $balance = $this->_model::where('gf_socioeconomic_id', $request->gf_socioeconomic_id)
                                ->get()
                                ->map(function($balance){
                                    $totalIngresos = 0;
                                    $totalEgresos = 0;

                                    if(strtolower($balance->type_balance) === 'income') {
                                        $totalIngresos += $balance->monthly;
                                    } else {
                                        $totalEgresos += $balance->monthly;
                                    }

                                    return ['totalIngresos' => $totalIngresos, 'totalEgresos' => $totalEgresos];
                                })
                                ->reduce(function ($carry, $item) {
                                    $carry['totalIngresos'] += $item['totalIngresos'];
                                    $carry['totalEgresos'] += $item['totalEgresos'];
                                    return $carry;
                                }, ['totalIngresos' => 0, 'totalEgresos' => 0]);

        $paginate['income'] =  $balance['totalIngresos'];
        $paginate['expense'] = $balance['totalEgresos'];
        

    return response()->json($paginate);
    }

    
    public function store(Request $request)
    {
 
        try {     
            $obj = $this->_model::updateOrCreate(
                        ['id' => $request->id],
                        $request->except('income')
                    );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['data' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), "success" => false, 'error' => true]); 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, $this->_getValidations('update', $id));

        try {
            $all = $request->all();
            $obj = $this->_model::find($id)->fill($all);

            $obj->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    public function destroy($id)
    {
        try {
            $obj = $this->_model::findOrFail($id)->delete();

            return response()->json(["data" => $obj, "success" => true]);

        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(["data" => [], "error" => __($this->_ERROR_MSG)]);
        }
    }

}
