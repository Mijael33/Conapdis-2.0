<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyParishRequest;
use App\Http\Requests\StoreParishRequest;
use App\Http\Requests\UpdateParishRequest;
use App\Models\Municipality;
use App\Models\Parish;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParishesController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('parish_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parishes = Parish::with(['municipality'])->get();

        return view('frontend.parishes.index', compact('parishes'));
    }

    public function create()
    {
        abort_if(Gate::denies('parish_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('frontend.parishes.create', compact('municipalities'));
    }

    public function store(StoreParishRequest $request)
    {
        $parish = Parish::create($request->all());

        return redirect()->route('frontend.parishes.index');
    }

    public function edit(Parish $parish)
    {
        abort_if(Gate::denies('parish_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parish->load('municipality');

        return view('frontend.parishes.edit', compact('municipalities', 'parish'));
    }

    public function update(UpdateParishRequest $request, Parish $parish)
    {
        $parish->update($request->all());

        return redirect()->route('frontend.parishes.index');
    }

    public function show(Parish $parish)
    {
        abort_if(Gate::denies('parish_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->load('municipality');

        return view('frontend.parishes.show', compact('parish'));
    }

    public function destroy(Parish $parish)
    {
        abort_if(Gate::denies('parish_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->delete();

        return back();
    }

    public function massDestroy(MassDestroyParishRequest $request)
    {
        Parish::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
