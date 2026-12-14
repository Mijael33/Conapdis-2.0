<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfInstitution;
use App\Models\Gestion\GfSocioFamily;

class InterviewIntitutionsController extends Controller
{
    protected $_table = "gf_institutions";
    protected $_module = "admin/gestion/familia/initial_interview";
    protected $_model = GfInstitution::class;


    public function __construct()
    {
        parent::__construct();
    }

    public function getData(Request $request)
    {
        
        $paginate = Paginate::get($this->_model, $request, $this->_table, null, function ($query) use($request){
                                        return $query->where('gfam_socio_family_id', $request->gfam_socio_family_id);
                                    }
                                );

        return response()->json($paginate);
    }

    public function store(Request $request)
    {

        try {     
            $socioFamily = GfSocioFamily::find($request->gfam_socio_family_id);
            
            if($socioFamily) {
                $socioFamily->is_required_institution = ($request->is_required_institution == 'on' || $request->is_required_institution == 1) ? 1 : 0;
                $socioFamily->save();
            }

            // Asegurar municipio_id válido para cumplir FK
            $municipioId = $request->input('municipio_id', $request->input('municipality_id'));
            if (!$municipioId) {
                return response()->json([
                    'success' => false,
                    'message' => 'municipio_id es requerido'
                ], 422);
            }
            if (!\DB::table('municipios')->where('id', $municipioId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'municipio_id inválido'
                ], 422);
            }

            $data = $request->except('is_required_institution');
            $data['municipio_id'] = $municipioId;

            $obj = $this->_model::updateOrCreate(
                        ['id' => $request->id],
                        $data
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
