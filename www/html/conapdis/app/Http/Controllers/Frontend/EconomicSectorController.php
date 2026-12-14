<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyEconomicSectorRequest;
use App\Http\Requests\StoreEconomicSectorRequest;
use App\Http\Requests\UpdateEconomicSectorRequest;
use App\Models\EconomicSector;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicSectorController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('economic_sector_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicSectors = EconomicSector::all();

        return view('frontend.economicSectors.index', compact('economicSectors'));
    }

    public function create()
    {
        abort_if(Gate::denies('economic_sector_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicSectors.create');
    }

    public function store(StoreEconomicSectorRequest $request)
    {
        $economicSector = EconomicSector::create($request->all());

        return redirect()->route('frontend.economic-sectors.index');
    }

    public function edit(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicSectors.edit', compact('economicSector'));
    }

    public function update(UpdateEconomicSectorRequest $request, EconomicSector $economicSector)
    {
        $economicSector->update($request->all());

        return redirect()->route('frontend.economic-sectors.index');
    }

    public function show(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.economicSectors.show', compact('economicSector'));
    }

    public function destroy(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicSector->delete();

        return back();
    }

    public function massDestroy(MassDestroyEconomicSectorRequest $request)
    {
        EconomicSector::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
