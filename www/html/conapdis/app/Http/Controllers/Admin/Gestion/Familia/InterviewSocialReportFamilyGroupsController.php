<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfSocialReportFamilyGroup;

class InterviewSocialReportFamilyGroupsController extends Controller
{
    protected $_table  = "gf_social_report_family_groups";
    protected $_module = "admin/gestion/familia/group_family_report";
    protected $_model  = GfSocialReportFamilyGroup::class;


    public function __construct()
    {
        parent::__construct();
    }

    public function getData(Request $request)
    {

        $paginate = Paginate::get(
            $this->_model,
            $request,
            $this->_table,
            null,
            function ($query) use ($request) {
                return $query->where('gf_social_report_id', $request->gf_social_report_id);
            }
        );

        return response()->json($paginate);
    }

    public function store(Request $request)
    {

        try {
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
