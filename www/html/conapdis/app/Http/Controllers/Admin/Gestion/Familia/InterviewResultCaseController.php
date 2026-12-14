<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Models\Role;
use App\Models\User;
use App\Helpers\Helpers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\GfResultCases;
use App\Models\Gestion\GfSpecialistCases;
use App\Models\Gestion\GfSpecialistCasesTemp;
use App\Models\Gestion\GfamInterviewSpecialist;

class InterviewResultCaseController extends Controller
{
    /* protected $_table  = "gfam_attendances";
    protected $_module = "admin/gestion/familia/attendances";
    protected $_model  = GfamInterviewSpecialist::class;
    protected $_title  = "Solicitantes";
 */
    public function __construct()
    {
        parent::__construct();
    }


    public function getUserForRole(Request $request, $role = null)
    {
        if (!$role) {
            return response()->json(['error' => 'Role not found'], 404);
        }

        $role = Role::where('slug', $role)->first();

        $users = User::where('role_id', $role->id)->get();

        return response()->json($users);
    }

    public function storeTemp(Request $request)
    {
        try {
            $request['is_attention'] = 1;
            $request['user_id'] = Auth::user()->id;
            $request['gf_result_case_id'] = Auth::user()->id + 1;

            $obj = GfSpecialistCasesTemp::updateOrCreate(
                ['id' => $request->id],
                $request->except('is_required_institution')
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['data' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), "success" => false, 'error' => true]);
        }
    }

    public function store(Request $request)
    {
        try {
            $request['is_required_team_discussion'] = ($request->is_required_team_discussion == 'on' || $request->is_required_team_discussion == 1) ? 1 : 0;
            $obj = GfResultCases::updateOrCreate($request->all());
            /* if ($obj->id) {

                $temps = GfSpecialistCasesTemp::where('gf_result_case_id', Auth::user()->id + 1)->get();

                if ($temps->count() > 0) {
                    foreach ($temps as $temp) {
                        $temp['gf_result_case_id'] = $obj->id;
                        $mainCases = new GfSpecialistCases();
                        $mainCases->fill($temp->toArray())->save();

                        $delete = GfSpecialistCasesTemp::find($temp->id)->delete();
                    }
                }
            } */

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['data' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), "success" => false, 'error' => true]);
        }
    }
}
