@extends('layout.default')
<style>
    /*
*
* ==========================================
* CUSTOM UTIL CLASSES
* ==========================================
*
*/
    /* Horizontal line */
    .collapsible-link::before {
        content: '';
        width: 14px;
        height: 2px;
        background: #333;
        position: absolute;
        top: calc(50% - 1px);
        right: 1rem;
        display: block;
        transition: all 0.3s;
    }

    /* Vertical line */
    .collapsible-link::after {
        content: '';
        width: 2px;
        height: 14px;
        background: #333;
        position: absolute;
        top: calc(50% - 7px);
        right: calc(1rem + 6px);
        display: block;
        transition: all 0.3s;
    }

    .collapsible-link[aria-expanded='true']::after {
        transform: rotate(90deg) translateX(-1px);
    }

    .collapsible-link[aria-expanded='true']::before {
        transform: rotate(180deg);
    }


    /*
*
* ==========================================
* FOR DEMO PURPOSES
* ==========================================
*
*/
</style>
@section('content')

@can('role_create')

<div style="margin-bottom: 10px;" class="row">

    <div class="col-lg-12">

        <a class="btn btn-success" href="{{ route('admin.roles.create') }}">

            {{ trans('global.add') }} &nbsp; <i class="fa fa-plus"></i>

        </a>

    </div>

</div>

@endcan

<div class="container">
    <div class="col-lg-12 mx-auto">
        <div id="accordionExample" class="accordion-toggle-arrow shadow">
            @foreach($roles as $key => $role)
            <form action="{{ route("admin.roles.update", [$role->id]) }}" method="POST">
                @method('PUT')

                @csrf
                <input name="role_id[]" value=" {{ $role->id }} " type="hidden">
                <div class="card">
                    <div id="headingOne_{{$key}}" class="card-header bg-white shadow-sm border-0" style="background-color:#ebedef;">
                        <h6 class="mb-0 font-weight-bold"><a href="#" data-toggle="collapse" data-target="#collapseOne_{{$key}}" aria-expanded="false" aria-controls="collapseOne_{{$key}}" class="d-block position-relative text-dark text-uppercase collapsible-link py-2 colapse"> {{ $role->title ?? '' }} </a></h6>
                    </div>
                    <div id="collapseOne_{{$key}}" aria-labelledby="headingOne_{{$key}}" data-parent="#accordionExample" class="collapse ">
                        <div class="card-body p-5">
                            <p class="font-weight-light m-0">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="container">
                                        <input type="checkbox" class="selectAll" id="chk_{{ $role->id }}">
                                        <span class="checkmark"></span>
                                        Todos
                                    </label>
                                </div>
                                <div class="col-md-9">
                                    <span class="pull-right">
                                        <input type="text" id="{{$key+1}}" class="form-control filtrarContenido" placeholder="Buscar Permiso" aria-label="Permiso" aria-describedby="basic-addon1">
                                    </span>
                                </div>
                            </div><br><br>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="hidden" name="title" value="{{ $role->title }}">
                                    <label for=""><strong>Módulo</strong></label>
                                    <select name="modulo_id" id="modulo_id_{{$role->id}}" class="form-control" {{ in_array($role->slug, ['super_admin','presidenta','director']) ? 'disabled' : '' }}>
                                        <option >seleccione...</option>
                                        @foreach($modulos as $modulo)
                                            <option value="{{ $modulo->id}}" {{($modulo->id == $role->modulo_id) ? 'selected' : ''}}>{{ $modulo->name}}</option>
                                        @endforeach
                                    </select>
                                    @if(in_array($role->slug, ['super_admin','presidenta','director']))
                                        <small class="text-muted">Este rol ve todos los módulos; no requiere selección.</small>
                                        <input type="hidden" name="modulo_id" value="">
                                    @endif
                                </div>
                                <br><br> <br><br> 
                                @foreach($premissions as $row)
                                @php
                                $permiso = \DB::table('permission_role')->where('role_id', $role->id)->where('permission_id', $row->id)->first();

                                @endphp
                                <div class="col-md-4 busquedaRapida_{{$key+1}}">
                                    <label class="container">
                                        @if(isset($permiso))
                                        <input type="checkbox" class="chk_{{ $role->id }}" name="permissions[]" value=" {{ $row->id }} " checked>
                                        @else
                                        <input type="checkbox" class="chk_{{ $role->id }}" name="permissions[]" value=" {{ $row->id }} ">
                                        @endif
                                        <span class="checkmark"></span>
                                        {{ $row->title }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            </p>
                        </div>
                        <div class="form-group text-center">
                            <button class="btn btn-light-success font-weight-bold mr-1 mb-1" type="submit">
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            @endforeach
        </div>
    </div>
</div>


@endsection

@section('scripts')

@parent
<script type="text/javascript">
    $(document).ready(function() {
        (function($) {
            $('.filtrarContenido').keyup(function() {
                var ValorBusqueda = new RegExp($(this).val(), 'i');
                var id = $(this).attr('id');
                $('.busquedaRapida_' + id + ' label').hide();
                $('.busquedaRapida_' + id + ' label').filter(function() {
                    return ValorBusqueda.test($(this).text());
                }).show();
            })
        }(jQuery));
    });
</script>
<script>
    // Deshabilitar select módulo en roles exentos por si re-renderiza por JS
    $(function(){
        $('[id^="modulo_id_"]').each(function(){
            var id = $(this).attr('id');
            var roleId = id.split('_').pop();
            var isExempt = $(this).is(':disabled');
            if(isExempt){ $(this).prop('disabled', true); }
        });
    });
    $('.selectAll').on('click', function() {
        var id = '.' + $(this).attr("id");

        if ($(this).prop('checked') == true) {
            $(id).each(function(index, element) {

                $(element).prop("checked", true);


            });
        } else {
            $(id).each(function(index, element) {
                $(element).prop("checked", false);
            });
        }
    });

    $('.colapse').on('click', function() {
        var data = $(this).attr("data-target");

        if ($(this).attr('aria-expanded') == 'false') {
            $(this).attr('aria-expanded', false);
            $(data).attr('class', "collapse");
        }
        // $(this).attr('aria-expanded', false);
        //
    });
</script>
@endsection