<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyEconomicActivyRequest;
use App\Http\Requests\StoreEconomicActivyRequest;
use App\Http\Requests\UpdateEconomicActivyRequest;
use App\Models\EconomicActivy;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicActiviesController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('economic_activy_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicActivies = EconomicActivy::all();

        return view('frontend.economicActivies.index', compact('economicActivies'));
    }

    public function create()
    {
        abort_if(Gate::denies('economic_activy_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicActivies.create');
    }

    public function store(StoreEconomicActivyRequest $request)
    {
        $economicActivy = EconomicActivy::create($request->all());

        return redirect()->route('frontend.economic-activies.index');
    }

    public function edit(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicActivies.edit', compact('economicActivy'));
    }

    public function update(UpdateEconomicActivyRequest $request, EconomicActivy $economicActivy)
    {
        $economicActivy->update($request->all());

        return redirect()->route('frontend.economic-activies.index');
    }

    public function show(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicActivies.show', compact('economicActivy'));
    }

    public function destroy(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicActivy->delete();

        return back();
    }

    public function massDestroy(MassDestroyEconomicActivyRequest $request)
    {
        EconomicActivy::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
