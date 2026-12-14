<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Helpers\Helpers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfInstitution;
use App\Models\Gestion\GfSocioFamily;
use App\Models\Gestion\GfSocioFamilyGroup;
use Illuminate\Support\Facades\Auth;

class InterviewSocioFamliyController extends Controller
{
    protected $_table  = "gf_socio_families";
    protected $_module = "admin/gestion/familia/socio_family";
    protected $_model  = GfSocioFamily::class;


    public function __construct()
    {
        parent::__construct();
    }

    public function store(Request $request)
    {
        try {
            $request['is_required_intimate_family']        = ($request->is_required_intimate_family == 'on' || $request->is_required_intimate_family == 1) ? 1 : 0;

            $obj = $this->_model::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['data' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), "success" => false, 'error' => true]);
        }
    }
    private function guardarRegistro(array $sociofamilies)
    {
        /* $sociofamilies = json_decode($request->input('sociofamilies'), true);
        $institutions  = json_decode($request->input('institutions'), true);
        $familygroup   = json_decode($request->input('familygroup'), true);
        
        $registroId = $this->guardarRegistro($sociofamilies);
        
        // Asociar el ID del registro a los otros arreglos
        $this->saveInstitutions($institutions, $registroId);
        $this->savefamilygroup($familygroup, $registroId);


        return response()->json(['message' => 'Datos guardados exitosamente']); */

        $obj = $this->_model::create($sociofamilies);

        return $obj->id;
    }
    private function saveInstitutions(array $institutions, int $registroId)
    {
        foreach ($institutions as $inst) {
            $inst['gfam_socio_family_id'] = $registroId;
            /* $inst['estado_id'] = $inst['state_id'];
            $inst['municipio_id'] = $inst['municipality_id'];
            $inst['parroquia_id'] = $inst['parishe_id']; */
            //$inst['user_id'] = Auth::user()->id;

            // Crear un nuevo usuario en la base de datos
            $obj = new GfInstitution();
            $obj->fill($inst);
            $obj->save();
        }
    }

    private function savefamilygroup(array $familygroup, int $registroId)
    {
        foreach ($familygroup as $family) {
            $family['gfam_socio_family_id'] = $registroId;
            $family['user_id'] = Auth::user()->id;

            // Crear una nueva venta en la base de datos
            $obj = new GfSocioFamilyGroup();
            $obj->fill($family);
            $obj->save();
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
