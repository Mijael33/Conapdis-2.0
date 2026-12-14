@if(request()->is('admin/act-of-compliances') && empty($row->certtificadoAbi))
    <a class="btn btn-xs btn-success generarAct" href="#" onclick="generarCert({{ $row->id }});">
        Generar Certificado ABI
    </a>
@endif
@if(request()->is('admin/certificate-abis') && $row->status == 'created')
    @if(Utilities::roleConect()->slug == 'presidenta')
        <a class="btn btn-xs btn-success" href="#" onclick="firmarCert({{ $row->id }});">
            Firmar ABI
        </a>
    @endif
@endif
@can($viewGate)
    @if(!request()->is('admin/ordering-ballots')) 
        <a class="btn btn-xs btn-primary" href="{{ route('admin.' . $crudRoutePart . '.show', $row->id) }}">
            {{ trans('global.view') }}
        </a>
    @endif
    @if(request()->is('admin/act-of-compliances')) 
        <a class="btn btn-xs btn-warning" target="_blank" href="{{ route('admin.' . $crudRoutePart . '.pdfShow', $row->id) }}">
            PDF
        </a>
    @endif
    @if(request()->is('admin/ordering-ballots')) 
        <a class="btn btn-xs btn-warning" target="_blank" href="{{ route('admin.' . $crudRoutePart . '.pdfShow', $row->id) }}">
            PDF
        </a>
    @endif
    @if(request()->is('admin/certificate-abis')) 
        <a class="btn btn-xs btn-warning" target="_blank" href="{{ route('admin.' . $crudRoutePart . '.pdfShow', $row->id) }}">
            PDF
        </a>
    @endif
   
@endcan
@can($editGate)
    <a class="btn btn-xs btn-info" href="{{ route('admin.' . $crudRoutePart . '.edit', $row->id) }}">
        {{ trans('global.edit') }}
    </a>
@endcan
@can($deleteGate)
    <form action="{{ route('admin.' . $crudRoutePart . '.destroy', $row->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
        <input type="hidden" name="_method" value="DELETE">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
    </form>
@endcan