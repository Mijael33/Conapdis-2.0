<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParishRequest;
use App\Http\Requests\UpdateParishRequest;
use App\Http\Resources\Admin\ParishResource;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Parish;
use Gate;



class ParishesApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('parish_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return ParishResource::collection(Parish::with(['municipality'])->orderBy('nombre', 'asc')->get());
    }

    public function store(StoreParishRequest $request)
    {
        $parish = Parish::create($request->all());

        return (new ParishResource($parish))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Parish $parish)
    {
        abort_if(Gate::denies('parish_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ParishResource($parish->load(['municipality']));
    }

    public function update(UpdateParishRequest $request, Parish $parish)
    {
        $parish->update($request->all());

        return (new ParishResource($parish))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Parish $parish)
    {
        abort_if(Gate::denies('parish_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function parishesForMunicipality(Request $request)
    {
        $parishes = Parish::where('municipio_id', $request->municipality_id)->orderBy('nombre', 'asc')->get();
        

        return ParishResource::collection($parishes);
    }

    public function sectorsForParishe(Request $request)
    {
        $sectors = DB::table('sectores as s')
                    ->where('s.parroquia_id',$request->parishe_id)
                    ->select('s.id','s.nombre as name')
                    ->get(); 
        return response()->json($sectors);
    }
}
