<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyGuidePreferentialAttentionRequest;
use App\Http\Requests\StoreGuidePreferentialAttentionRequest;
use App\Http\Requests\UpdateGuidePreferentialAttentionRequest;
use App\Models\GuideInspection;
use App\Models\GuidePreferentialAttention;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class GuidePreferentialAttentionController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('guide_preferential_attention_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = GuidePreferentialAttention::with(['guide_inspection'])->select(sprintf('%s.*', (new GuidePreferentialAttention)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'guide_preferential_attention_show';
                $editGate      = 'guide_preferential_attention_edit';
                $deleteGate    = 'guide_preferential_attention_delete';
                $crudRoutePart = 'guide-preferential-attentions';

                return view('partials.datatablesActions', compact(
                    'viewGate',
                    'editGate',
                    'deleteGate',
                    'crudRoutePart',
                    'row'
                ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('pleno_acceso', function ($row) {
                return '<input type="checkbox" disabled ' . ($row->pleno_acceso ? 'checked' : null) . '>';
            });
            $table->editColumn('buen_trato', function ($row) {
                return '<input type="checkbox" disabled ' . ($row->buen_trato ? 'checked' : null) . '>';
            });
            $table->editColumn('debida_informacion', function ($row) {
                return '<input type="checkbox" disabled ' . ($row->debida_informacion ? 'checked' : null) . '>';
            });
            $table->editColumn('agilidad_en_los_tramites', function ($row) {
                return '<input type="checkbox" disabled ' . ($row->agilidad_en_los_tramites ? 'checked' : null) . '>';
            });
            $table->addColumn('guide_inspection_num_guia', function ($row) {
                return $row->guide_inspection ? $row->guide_inspection->num_guia : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'pleno_acceso', 'buen_trato', 'debida_informacion', 'agilidad_en_los_tramites', 'guide_inspection']);

            return $table->make(true);
        }

        return view('admin.guidePreferentialAttentions.index');
    }

    public function create()
    {
        abort_if(Gate::denies('guide_preferential_attention_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.guidePreferentialAttentions.create', compact('guide_inspections'));
    }

    public function store(StoreGuidePreferentialAttentionRequest $request)
    {
        $guidePreferentialAttention = GuidePreferentialAttention::create($request->all());

        return redirect()->route('admin.guide-preferential-attentions.index');
    }

    public function edit(GuidePreferentialAttention $guidePreferentialAttention)
    {
        abort_if(Gate::denies('guide_preferential_attention_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guidePreferentialAttention->load('guide_inspection');

        return view('admin.guidePreferentialAttentions.edit', compact('guidePreferentialAttention', 'guide_inspections'));
    }

    public function update(UpdateGuidePreferentialAttentionRequest $request, GuidePreferentialAttention $guidePreferentialAttention)
    {
        $guidePreferentialAttention->update($request->all());

        return redirect()->route('admin.guide-preferential-attentions.index');
    }

    public function show(GuidePreferentialAttention $guidePreferentialAttention)
    {
        abort_if(Gate::denies('guide_preferential_attention_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidePreferentialAttention->load('guide_inspection');

        return view('admin.guidePreferentialAttentions.show', compact('guidePreferentialAttention'));
    }

    public function destroy(GuidePreferentialAttention $guidePreferentialAttention)
    {
        abort_if(Gate::denies('guide_preferential_attention_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidePreferentialAttention->delete();

        return back();
    }

    public function massDestroy(MassDestroyGuidePreferentialAttentionRequest $request)
    {
        $guidePreferentialAttentions = GuidePreferentialAttention::find(request('ids'));

        foreach ($guidePreferentialAttentions as $guidePreferentialAttention) {
            $guidePreferentialAttention->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
