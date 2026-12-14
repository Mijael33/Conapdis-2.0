<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStateRequest;
use App\Http\Requests\UpdateStateRequest;
use App\Http\Resources\Admin\StateResource;
use App\Models\State;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StatesApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('state_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return StateResource::collection(State::where('pais_id', 1)->with(['country'])->orderBy('nombre', 'asc')->get());
    }

    public function store(StoreStateRequest $request)
    {
        $state = State::create($request->all());

        return (new StateResource($state))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(State $state)
    {
        abort_if(Gate::denies('state_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new StateResource($state->load(['country']));
    }

    public function update(UpdateStateRequest $request, State $state)
    {
        $state->update($request->all());

        return (new StateResource($state))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(State $state)
    {
        abort_if(Gate::denies('state_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $state->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getStates(Request $request)
    {
        $states = State::where('pais_id', 1)->get();
        return StateResource::collection($states);
    }

    public function getEstadosPorPais($id)
    {
        $estados = State::where('pais_id', $id)->get();

        $estados->transform(function ($state) {
                return [
                    'id'            => $state->id,
                    'Pais'          => ($state->country) ? $state->country->nombre : '',
                    'codigoPais'    => $state->pais_id,
                    'valor'         => $state->nombre,
                ];
        });

        return response()->json($estados);
    }
}
